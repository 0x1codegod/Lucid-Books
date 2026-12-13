// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// BAD: tx.origin is the account that started the whole chain of calls, not the contract talking to you.
contract PhishableWallet {
    address public owner;

    constructor() payable {
        owner = msg.sender;
    }

    function transferTo(address payable to, uint256 amount) external {
        require(tx.origin == owner, "not the owner");
        (bool ok, ) = to.call{ value: amount }("");
        require(ok, "send failed");
    }
}

// GOOD: msg.sender is whoever called THIS function, directly.
contract SafeWallet {
    address public owner;

    constructor() payable {
        owner = msg.sender;
    }

    function transferTo(address payable to, uint256 amount) external {
        require(msg.sender == owner, "not the owner");
        (bool ok, ) = to.call{ value: amount }("");
        require(ok, "send failed");
    }
}

interface IWallet {
    function transferTo(address payable to, uint256 amount) external;
}

// The trap: the owner is tricked into calling any function on this contract ("claim your free token!").
contract Phisher {
    address payable public immutable thief;

    constructor() {
        thief = payable(msg.sender);
    }

    function claimFreeToken(IWallet victim) external {
        victim.transferTo(thief, address(victim).balance);
    }
}
