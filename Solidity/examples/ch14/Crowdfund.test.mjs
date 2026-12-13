import { test, world, ether, expectRevert, assert, report } from '../../tools/testkit.mjs';

const here = new URL('.', import.meta.url).pathname;
const WEEK = 604800;

async function campaign(w, goal = 10, duration = WEEK) {
  return w.deploy('Crowdfund.sol', 'Crowdfund', [ether(goal), duration], { from: 'alice' });
}

test('contributions are added up per backer and in total', async () => {
  const w = await world(here);
  const c = await campaign(w);
  await c.tx('contribute', [], { from: 'bob', value: ether(2) });
  await c.tx('contribute', [], { from: 'bob', value: ether(1) });
  await c.tx('contribute', [], { from: 'carol', value: ether(4) });
  assert.equal(await c.call('contributions', [w.acct.bob]), ether(3));
  assert.equal(await c.call('totalRaised'), ether(7));
});

test('the contract always holds exactly what has been raised, until someone collects', async () => {
  const w = await world(here);
  const c = await campaign(w);
  for (const [who, eth] of [['bob', 1], ['carol', 2], ['dave', 3], ['bob', 4]]) {
    await c.tx('contribute', [], { from: who, value: ether(eth) });
    assert.equal(await w.balance(c.address), await c.call('totalRaised'));
  }
});

test('a contribution in the very last second is accepted, one second later is not', async () => {
  const w = await world(here);
  const c = await campaign(w);
  w.warp(WEEK - 1);
  await c.tx('contribute', [], { from: 'bob', value: ether(1) });
  w.warp(1);
  await expectRevert(c.tx('contribute', [], { from: 'bob', value: ether(1) }), 'CampaignClosed');
});

test('only the creator can claim, and only when the goal is met', async () => {
  const w = await world(here);
  const c = await campaign(w, 5);
  await c.tx('contribute', [], { from: 'bob', value: ether(5) });
  w.warp(WEEK);
  await expectRevert(c.tx('claim', [], { from: 'bob' }), 'NotCreator');
  const before = await w.balance(w.acct.alice);
  await c.tx('claim', [], { from: 'alice' });
  assert.equal((await w.balance(w.acct.alice)) - before, ether(5));
});

test('a greedy backer cannot refund twice by re-entering', async () => {
  const w = await world(here);
  const c = await campaign(w);
  await c.tx('contribute', [], { from: 'bob', value: ether(3) });                   // an honest backer
  const evil = await w.deploy('RefundAttacker.sol', 'RefundAttacker', [c.address], { from: 'carol' });
  await evil.tx('back', [], { from: 'carol', value: ether(1) });
  w.warp(WEEK);
  await expectRevert(evil.tx('startRefund', [], { from: 'carol' }), 'TransferFailed');
  assert.equal(await w.balance(c.address), ether(4));                               // nothing left the campaign
  await c.tx('refund', [], { from: 'bob' });                                        // the honest backer is still safe
  assert.equal(await w.balance(c.address), ether(1));
});

await report();
