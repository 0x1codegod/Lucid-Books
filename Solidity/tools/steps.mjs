// Runs a .steps transcript against the in-process chain and returns the text the book shows.
//   compile A.sol B.sol
//   deploy Contract [json-args] [as name] [from acct] [value 1 ether]
//   tx name.fn [json-args] [from acct] [value 1 ether] [gas]
//   call name.fn [json-args] [from acct]
//   balance name-or-account        warp seconds        say text
// In json-args, "@alice" means the address of account alice, "@name" the address of a deployed contract.
import fs from 'node:fs';
import path from 'node:path';
import { keccak256, toUtf8Bytes, parseUnits } from 'ethers';
import { compile, Chain, Interface, formatEther, ETHER } from './chain.mjs';

const UNITS = { wei: 1n, gwei: 10n ** 9n, ether: ETHER };
const PANIC = { 0x01: 'assertion failed', 0x11: 'arithmetic overflow or underflow', 0x12: 'division by zero', 0x21: 'invalid enum value', 0x22: 'bad storage encoding', 0x31: 'pop on empty array', 0x32: 'array index out of bounds', 0x41: 'too much memory', 0x51: 'call to a zero-initialised function pointer' };

export async function runSteps(file) {
  const dir = path.dirname(file);
  const lines = fs.readFileSync(file, 'utf8').split('\n').map(l => l.trim()).filter(l => l && !l.startsWith('#'));
  const out = [];
  const chain = await Chain.create();
  let compiled = null, warnings = [];
  const inst = {};                       // name -> { address, iface, contract }
  const ifaces = [];                     // every interface, for decoding errors and events
  const nameOf = (addr) => chain.names.get(addr) || addr.slice(0, 6) + '…' + addr.slice(-4);

  const resolveArg = (v) => {
    if (typeof v === 'string' && /^\d+(\.\d+)?\s(wei|gwei|ether)$/.test(v)) { const [n, u] = v.split(' '); return parseUnits(n, u === 'wei' ? 0 : u === 'gwei' ? 9 : 18); }
    if (typeof v === 'string' && v.startsWith('@')) {
      const n = v.slice(1);
      if (chain.accounts[n]) return chain.accounts[n];
      if (inst[n]) return inst[n].address;
      throw new Error('unknown name ' + v);
    }
    if (Array.isArray(v)) return v.map(resolveArg);
    if (v && typeof v === 'object') return Object.fromEntries(Object.entries(v).map(([k, x]) => [k, resolveArg(x)]));
    return v;
  };
  const show = (v) => {
    if (typeof v === 'bigint') return v.toString();
    if (typeof v === 'string' && /^0x[0-9a-fA-F]{40}$/.test(v)) return nameOf(v);
    if (typeof v === 'string') return v.startsWith('0x') ? v : JSON.stringify(v);
    if (Array.isArray(v) || (v && typeof v === 'object' && typeof v.toArray === 'function')) return '[' + [...v].map(show).join(', ') + ']';
    return String(v);
  };
  const opts = (toks) => {            // peel options off the end of a token list
    const o = { from: 'alice', value: 0n, as: null, gas: false };
    for (let i = 0; i < toks.length;) {
      const t = toks[i];
      if (t === 'from') { o.from = toks[i + 1]; toks.splice(i, 2); }
      else if (t === 'as') { o.as = toks[i + 1]; toks.splice(i, 2); }
      else if (t === 'value') { o.value = BigInt(toks[i + 1]) * UNITS[toks[i + 2]]; toks.splice(i, 3); }
      else if (t === 'gas') { o.gas = true; toks.splice(i, 1); }
      else i++;
    }
    return o;
  };
  const split = (rest) => {            // "name.fn [..json..] opts" -> head, json, option tokens
    const m = rest.match(/^(\S+?)(?:\s+(\[.*\]))?((?:\s+(?:from|as|value|gas)\b.*)?)$/);
    return { head: m[1], json: m[2] ? JSON.parse(m[2]) : [], toks: m[3].trim() ? m[3].trim().split(/\s+/) : [] };
  };
  const failText = (r) => (r.error && r.error !== 'revert') ? `failed: ${r.error}` : decodeRevert(r.revertData);
  const decodeRevert = (data) => {
    if (!data || data === '0x') return 'reverted (no reason given)';
    if (data.startsWith('0x08c379a0')) { try { return 'reverted: Error(' + JSON.stringify(new Interface(['error Error(string)']).parseError(data).args[0]) + ')'; } catch { /* fall through */ } }
    if (data.startsWith('0x4e487b71')) { const code = Number(BigInt('0x' + data.slice(10))); return `reverted: Panic(0x${code.toString(16).padStart(2, '0')}) ${PANIC[code] || ''}`.trim(); }
    for (const i of ifaces) { try { const e = i.parseError(data); if (e) return `reverted: ${e.name}(${e.args.map(show).join(', ')})`; } catch { /* next */ } }
    return 'reverted: unknown error ' + data.slice(0, 10);
  };
  const eventLines = (logs) => logs.map(l => {
    for (const i of ifaces) { try { const e = i.parseLog(l); if (e) return `  event ${e.name}(${e.fragment.inputs.map((p, k) => `${p.name}=${show(e.args[k])}`).join(', ')})`; } catch { /* next */ } }
    return '  event (undecoded)';
  });

  for (const line of lines) {
    const [cmd, ...restArr] = line.split(/\s+/); const rest = line.slice(cmd.length).trim();
    if (cmd === 'compile') {
      ({ contracts: compiled, warnings } = compile(rest.split(/\s+/).map(f => path.join(dir, f))));
      if (warnings.length) throw new Error('compiler warnings in ' + rest + ':\n' + warnings.join('\n'));
      for (const c of Object.values(compiled)) ifaces.push(new Interface(c.abi));
    } else if (cmd === 'say') { out.push('# ' + rest); }
    else if (cmd === 'topic') { out.push(`> keccak256("${rest}")`); out.push('  = ' + keccak256(toUtf8Bytes(rest))); }
    else if (cmd === 'warp') { chain.warp(Number(rest)); out.push(`(time moves forward ${rest} seconds)`); }
    else if (cmd === 'deploy') {
      const { head, json, toks } = split(rest); const o = opts(toks);
      const c = compiled[head]; if (!c) throw new Error('no contract ' + head);
      const iface = new Interface(c.abi);
      const data = c.bytecode + (json.length ? iface.encodeDeploy(json.map(resolveArg)).slice(2) : '');
      const r = await chain.run({ from: chain.accounts[o.from], value: o.value, data });
      const name = o.as || head.toLowerCase();
      out.push(`> deploy ${head}${json.length ? '(' + json.map(a => show(resolveArg(a))).join(', ') + ')' : ''} from ${o.from}${o.value ? ' with ' + formatEther(o.value) + ' ether' : ''}`);
      if (!r.ok) { out.push('  ' + failText(r)); continue; }
      inst[name] = { address: r.created, iface, contract: head }; chain.names.set(r.created, name);
      out.push(`  ok: ${head} is now "${name}"`);
      out.push(...eventLines(r.logs));
    } else if (cmd === 'tx' || cmd === 'call') {
      const { head, json, toks } = split(rest); const o = opts(toks);
      const [n, fn] = head.split('.'); const t = inst[n]; if (!t) throw new Error('no instance ' + n);
      const args = json.map(resolveArg);
      const data = t.iface.encodeFunctionData(fn, args);
      const label = `${n}.${fn.split('(')[0]}(${args.map(show).join(', ')})`;
      const r = await chain.run({ from: chain.accounts[o.from], to: t.address, value: o.value, data });
      out.push(`> ${label} from ${o.from}${o.value ? ' with ' + formatEther(o.value) + ' ether' : ''}`);
      if (!r.ok) { out.push('  ' + failText(r)); continue; }
      if (cmd === 'tx') { out.push('  ok' + (o.gas ? `, gas used ${r.gasUsed}` : '')); out.push(...eventLines(r.logs)); }
      const frag = t.iface.getFunction(fn);
      if (cmd === 'call' && frag.outputs.length) { const res = t.iface.decodeFunctionResult(fn, r.returnValue); out.push('  = ' + (res.length === 1 ? show(res[0]) : '[' + [...res].map(show).join(', ') + ']')); }
      else if (cmd === 'call') out.push('  (no return value)');
    } else if (cmd === 'send' || cmd === 'raw') {
      const toks = rest.split(/\s+/); const name = toks.shift(); const data = cmd === 'raw' ? toks.shift() : '0x'; const o = opts(toks);
      const t = inst[name]; if (!t) throw new Error('no instance ' + name);
      const r = await chain.run({ from: chain.accounts[o.from], to: t.address, value: o.value, data });
      out.push(`> ${cmd === 'send' ? 'send' : 'raw call ' + data + ' to'} ${name}${cmd === 'send' ? '' : ''} from ${o.from}${o.value ? ' with ' + formatEther(o.value) + ' ether' : ''}`);
      if (!r.ok) { out.push('  ' + failText(r)); continue; }
      out.push('  ok'); out.push(...eventLines(r.logs));
    } else if (cmd === 'balance') {
      const a = chain.accounts[rest] || inst[rest]?.address; out.push(`> balance of ${rest}`); out.push('  = ' + formatEther(await chain.balance(a)) + ' ether');
    } else throw new Error('unknown step: ' + line);
  }
  return out.join('\n');
}
