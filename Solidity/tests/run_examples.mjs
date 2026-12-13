// Compiles every example and solution with the pinned solc, runs every .steps transcript, compares with .out.
//   node tests/run_examples.mjs [--update] [--only SUBSTRING]
// A .sol file must compile with NO warnings, unless its first line is "// @diagnostics":
// then its compiler messages are the example's output (used for the "old code" appendix).
import fs from 'node:fs';
import path from 'node:path';
import solc from 'solc';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';
import { compile, SOLC_VERSION, EVM_VERSION } from '../tools/chain.mjs';
import { runSteps } from '../tools/steps.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const args = process.argv.slice(2);
const UPDATE = args.includes('--update');
const ONLY = args.includes('--only') ? args[args.indexOf('--only') + 1] : '';

function walk(d) { return fs.readdirSync(d, { withFileTypes: true }).flatMap(e => e.isDirectory() ? walk(path.join(d, e.name)) : [path.join(d, e.name)]); }
const files = ['examples', 'solutions'].filter(d => fs.existsSync(path.join(ROOT, d))).flatMap(d => walk(path.join(ROOT, d))).sort();

function diagnostics(file) {
  const src = fs.readFileSync(file, 'utf8');
  const input = { language: 'Solidity', sources: { [path.basename(file)]: { content: src } }, settings: { evmVersion: EVM_VERSION, outputSelection: { '*': { '*': ['abi'] } } } };
  const out = JSON.parse(solc.compile(JSON.stringify(input)));
  return (out.errors || []).map(e => `${e.severity} ${e.errorCode}: ${e.message}`).join('\n');
}

let n = 0, bad = 0;
const check = (f, got) => {
  const o = f.endsWith('.test.mjs') ? f.replace(/\.test\.mjs$/, '.test.out') : f.replace(/\.(sol|steps)$/, '.out'); const rel = path.relative(ROOT, f);
  if (UPDATE) { if (got) fs.writeFileSync(o, got + '\n'); else if (fs.existsSync(o)) fs.unlinkSync(o); return; }
  const want = fs.existsSync(o) ? fs.readFileSync(o, 'utf8').replace(/\n$/, '') : '';
  if (want !== got) { console.log(`DIFF ${rel}\n  want: ${JSON.stringify(want.slice(0, 300))}\n  got:  ${JSON.stringify(got.slice(0, 300))}`); bad++; }
};
for (const f of files) {
  const rel = path.relative(ROOT, f);
  if (ONLY && !rel.includes(ONLY)) continue;
  const base = path.basename(f);
  try {
    if (f.endsWith('.sol') && !base.startsWith('_')) {
      n++;
      if (fs.readFileSync(f, 'utf8').startsWith('// @diagnostics')) { if (UPDATE || fs.existsSync(f.replace(/\.sol$/, '.out'))) check(f, diagnostics(f)); else { console.log('FAIL ' + rel + ': diagnostics file has no .out (run --update)'); bad++; } continue; }
      const { warnings } = compile([f]);
      if (warnings.length) throw new Error('compiler warnings:\n' + warnings.join('\n'));
    } else if (f.endsWith('.test.mjs')) {
      n++; const r = spawnSync('node', [f], { encoding: 'utf8' });
      if (r.status !== 0) throw new Error('tests failed:\n' + r.stdout + r.stderr);
      check(f, r.stdout.replace(/\n$/, ''));
    } else if (f.endsWith('.steps')) { n++; check(f, await runSteps(f)); }
  } catch (e) { console.log(`FAIL ${rel}: ${e.message}`); bad++; }
}
const day = new Date().toISOString().slice(0, 10);
if (!UPDATE && !bad && !ONLY) fs.writeFileSync(path.join(ROOT, 'tests/tested-with.txt'), `${SOLC_VERSION}\n${EVM_VERSION}\n${n}\n${day}\n`);
console.log(`examples: ${n} run, ${bad} failing  (solc ${SOLC_VERSION}, evm ${EVM_VERSION})`);
process.exit(bad ? 1 : 0);
