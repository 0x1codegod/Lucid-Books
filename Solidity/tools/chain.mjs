// A tiny in-process Ethereum for the Lucid Solidity examples.
// compile(): solc (JavaScript build). Chain: the real EVM (@ethereumjs/vm), no network, no mining.
import solc from 'solc';
import fs from 'node:fs';
import path from 'node:path';
import { Interface, getAddress, parseUnits, formatEther } from 'ethers';
import { Common, Mainnet, Hardfork } from '@ethereumjs/common';
import { createVM } from '@ethereumjs/vm';
import { createAddressFromString, createAccount, hexToBytes, bytesToHex, createZeroAddress } from '@ethereumjs/util';
import { createBlock } from '@ethereumjs/block';

export const EVM_VERSION = 'osaka';
export const SOLC_VERSION = solc.version();

/** Compile Solidity files. Warnings are returned, errors throw. */
export function compile(files, { optimize = false } = {}) {
  const sources = {};
  for (const f of files) sources[path.basename(f)] = { content: fs.readFileSync(f, 'utf8') };
  const input = {
    language: 'Solidity', sources,
    settings: { evmVersion: EVM_VERSION, optimizer: { enabled: optimize, runs: 200 },
      outputSelection: { '*': { '*': ['abi', 'evm.bytecode.object', 'evm.deployedBytecode.object', 'metadata'] } } },
  };
  const importCb = (p) => {
    for (const f of files) { const c = path.join(path.dirname(f), p); if (fs.existsSync(c)) return { contents: fs.readFileSync(c, 'utf8') }; }
    const lib = path.join(path.dirname(files[0]), '..', '_lib', p); if (fs.existsSync(lib)) return { contents: fs.readFileSync(lib, 'utf8') };
    return { error: 'File not found: ' + p };
  };
  const out = JSON.parse(solc.compile(JSON.stringify(input), { import: importCb }));
  const errors = (out.errors || []).filter(e => e.severity === 'error').map(e => e.formattedMessage);
  const warnings = (out.errors || []).filter(e => e.severity !== 'error').map(e => e.formattedMessage);
  if (errors.length) { const err = new Error('compile failed:\n' + errors.join('\n')); err.compile = true; throw err; }
  const contracts = {};
  for (const [file, cs] of Object.entries(out.contracts || {}))
    for (const [name, c] of Object.entries(cs)) contracts[name] = { file, abi: c.abi, bytecode: '0x' + c.evm.bytecode.object, deployed: '0x' + c.evm.deployedBytecode.object };
  return { contracts, warnings };
}

const ETHER = 10n ** 18n;
export class Chain {
  static async create() {
    const c = new Chain();
    c.common = new Common({ chain: Mainnet, hardfork: Hardfork.Osaka });
    c.vm = await createVM({ common: c.common });
    c.time = 1_800_000_000n;       // a fixed clock keeps every run identical
    c.number = 100n;
    c.names = new Map();           // address -> friendly name
    c.accounts = {};
    const ACC = { alice: '0x00000000000000000000000000000000000a11ce', bob: '0x0000000000000000000000000000000000000b0b', carol: '0x000000000000000000000000000000000000ca01', dave: '0x000000000000000000000000000000000000da7e' };
    for (const [n, a] of Object.entries(ACC)) { c.accounts[n] = getAddress(a); c.names.set(c.accounts[n], n); await c.fund(a, 100n * ETHER); }
    return c;
  }
  async fund(addr, wei) { await this.vm.stateManager.putAccount(createAddressFromString(addr), createAccount({ balance: wei })); }
  async balance(addr) { const a = await this.vm.stateManager.getAccount(createAddressFromString(addr)); return a ? a.balance : 0n; }
  warp(seconds) { this.time += BigInt(seconds); this.number += 1n; }
  block() { return createBlock({ header: { number: this.number, timestamp: this.time, gasLimit: 30_000_000n, baseFeePerGas: 0n } }, { common: this.common, skipConsensusFormatValidation: true }); }

  /** Run one transaction-like call. Returns { ok, returnValue, logs, gasUsed, created, revertData }. */
  async run({ from, to, data = '0x', value = 0n, gas = 15_000_000n }) {
    const res = await this.vm.evm.runCall({
      caller: createAddressFromString(from), origin: createAddressFromString(from),
      to: to ? createAddressFromString(to) : undefined, data: hexToBytes(data), value, gasLimit: gas, block: this.block(),
    });
    const er = res.execResult;
    await this.vm.evm.journal.cleanup();                         // a new transaction starts with cold storage
    this.vm.stateManager.originalStorageCache?.clear?.();
    const ok = !er.exceptionError;
    return { ok, returnValue: bytesToHex(er.returnValue), revertData: ok ? null : bytesToHex(er.returnValue),
      logs: ok ? (er.logs || []).map(([a, t, d]) => ({ address: getAddress(bytesToHex(a)), topics: t.map(bytesToHex), data: bytesToHex(d) })) : [],
      gasUsed: er.executionGasUsed, created: res.createdAddress ? getAddress(res.createdAddress.toString()) : null,
      error: er.exceptionError ? er.exceptionError.error : null };
  }
}
export { ETHER, Interface, parseUnits, formatEther };
