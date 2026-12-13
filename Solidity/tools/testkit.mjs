// A very small test kit for Solidity contracts, built on the in-process chain.
// Use: import { test, world, ether, expectRevert, assert, report } from '../../tools/testkit.mjs';
import path from 'node:path';
import assert from 'node:assert/strict';
import { fileURLToPath } from 'node:url';
import { keccak256, toUtf8Bytes } from 'ethers';
import { compile, Chain, Interface, ETHER } from './chain.mjs';

export { assert };
export const ether = (n) => BigInt(Math.round(n * 1e6)) * (ETHER / 1_000_000n);
const tests = [];
export function test(name, fn) { tests.push({ name, fn }); }

export class Reverted extends Error {}
const PANIC = { 0x01: 'assert failed', 0x11: 'overflow', 0x12: 'division by zero', 0x32: 'index out of bounds' };

/** A fresh chain, with compile + deploy helpers. dir is the folder that holds the .sol files. */
export async function world(dir) {
  const chain = await Chain.create();
  const all = [];
  const decodeRevert = (data) => {
    if (!data || data === '0x') return 'no reason';
    if (data.startsWith('0x08c379a0')) return 'Error: ' + new Interface(['error Error(string)']).parseError(data).args[0];
    if (data.startsWith('0x4e487b71')) { const c = Number(BigInt('0x' + data.slice(10))); return 'Panic: ' + (PANIC[c] || c); }
    for (const i of all) { try { const e = i.parseError(data); if (e) return `${e.name}(${[...e.args].join(', ')})`; } catch { /* next */ } }
    return 'unknown error ' + data.slice(0, 10);
  };
  const compiledCache = new Map();
  async function deploy(file, name, args = [], { from = 'alice', value = 0n } = {}) {
    const f = path.join(dir, file);
    if (!compiledCache.has(f)) { const { contracts, warnings } = compile([f]); if (warnings.length) throw new Error(warnings.join('\n')); compiledCache.set(f, contracts); }
    const c = compiledCache.get(f)[name]; const iface = new Interface(c.abi); all.push(iface);
    const data = c.bytecode + (args.length ? iface.encodeDeploy(args).slice(2) : '');
    const r = await chain.run({ from: chain.accounts[from], value, data });
    if (!r.ok) throw new Reverted(decodeRevert(r.revertData));
    const address = r.created; chain.names.set(address, name.toLowerCase());
    const parse = (logs) => logs.map(l => { for (const i of all) { try { const e = i.parseLog(l); if (e) return { name: e.name, args: Object.fromEntries(e.fragment.inputs.map((p, k) => [p.name, e.args[k]])) }; } catch { /* next */ } } return { name: '?', args: {} }; });
    return {
      address, iface,
      async call(fn, a = [], { from: f2 = 'alice' } = {}) {
        const r2 = await chain.run({ from: chain.accounts[f2], to: address, data: iface.encodeFunctionData(fn, a) });
        if (!r2.ok) throw new Reverted(decodeRevert(r2.revertData));
        const res = iface.decodeFunctionResult(fn, r2.returnValue); return res.length === 1 ? res[0] : res;
      },
      async tx(fn, a = [], { from: f2 = 'alice', value: v = 0n } = {}) {
        const r2 = await chain.run({ from: chain.accounts[f2], to: address, value: v, data: iface.encodeFunctionData(fn, a) });
        if (!r2.ok) throw new Reverted(decodeRevert(r2.revertData));
        return { events: parse(r2.logs), gasUsed: r2.gasUsed };
      },
    };
  }
  return { chain, deploy, acct: chain.accounts, balance: (a) => chain.balance(a), warp: (s) => chain.warp(s) };
}

export async function expectRevert(promise, text) {
  try { await promise; } catch (e) { if (!(e instanceof Reverted)) throw e; assert.ok(e.message.includes(text), `expected a revert containing "${text}" but got "${e.message}"`); return; }
  assert.fail(`expected a revert containing "${text}" but the call succeeded`);
}

export async function report() {
  let passed = 0, failed = 0;
  for (const t of tests) {
    try { await t.fn(); console.log('ok     - ' + t.name); passed++; }
    catch (e) { console.log('FAILED - ' + t.name + '\n         ' + String(e.message).split('\n')[0]); failed++; }
  }
  console.log(`\n${passed} passed, ${failed} failed`);
  process.exit(failed ? 1 : 0);
}
export { keccak256, toUtf8Bytes };
