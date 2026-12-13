import { test, world, ether, expectRevert, assert, report } from '../../tools/testkit.mjs';

const here = new URL('.', import.meta.url).pathname;

test('a deposit is recorded and announced', async () => {
  const w = await world(here);
  const vault = await w.deploy('Vault.sol', 'Vault');
  const { events } = await vault.tx('deposit', [], { from: 'bob', value: ether(1) });
  assert.equal(await vault.call('balances', [w.acct.bob]), ether(1));
  assert.equal(events[0].name, 'Deposited');
  assert.equal(events[0].args.amount, ether(1));
});

test('withdrawing returns the ether to the sender', async () => {
  const w = await world(here);
  const vault = await w.deploy('Vault.sol', 'Vault');
  await vault.tx('deposit', [], { from: 'bob', value: ether(2) });
  const before = await w.balance(w.acct.bob);
  await vault.tx('withdraw', [ether(0.5)], { from: 'bob' });
  assert.equal((await w.balance(w.acct.bob)) - before, ether(0.5));
  assert.equal(await vault.call('balances', [w.acct.bob]), ether(1.5));
});

test('withdrawing more than you own reverts with a custom error', async () => {
  const w = await world(here);
  const vault = await w.deploy('Vault.sol', 'Vault');
  await vault.tx('deposit', [], { from: 'bob', value: ether(1) });
  await expectRevert(vault.tx('withdraw', [ether(2)], { from: 'bob' }), 'InsufficientBalance');
});

test('nobody can touch another person\'s balance', async () => {
  const w = await world(here);
  const vault = await w.deploy('Vault.sol', 'Vault');
  await vault.tx('deposit', [], { from: 'bob', value: ether(1) });
  await expectRevert(vault.tx('withdraw', [1n], { from: 'carol' }), 'InsufficientBalance(0, 1)');
});

test('property: deposit then withdraw the same amount always restores the balance', async () => {
  const w = await world(here);
  const vault = await w.deploy('Vault.sol', 'Vault');
  let seed = 12345n;                                   // a fixed seed keeps the "random" amounts the same every run
  for (let i = 0; i < 25; i++) {
    seed = (seed * 6364136223846793005n + 1442695040888963407n) % (1n << 64n);
    const amount = 1n + (seed % 1_000_000_000_000_000_000n);
    await vault.tx('deposit', [], { from: 'dave', value: amount });
    await vault.tx('withdraw', [amount], { from: 'dave' });
  }
  assert.equal(await vault.call('balances', [w.acct.dave]), 0n);
});

test('gas: the first deposit costs more than the second', async () => {
  const w = await world(here);
  const vault = await w.deploy('Vault.sol', 'Vault');
  const first = await vault.tx('deposit', [], { from: 'bob', value: 1n });
  const second = await vault.tx('deposit', [], { from: 'bob', value: 1n });
  console.log(`         first deposit: ${first.gasUsed} gas, second deposit: ${second.gasUsed} gas`);
  assert.ok(first.gasUsed > second.gasUsed);
});

await report();
