// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// BAD: an "initializer" or "setter" that anyone can call. This is one of the most common real hacks.
contract OpenVault {
    address public owner;

    function initialize() external {
        owner = msg.sender;           // whoever calls first, or LAST, becomes the owner
    }

    function sweep() external {
        require(msg.sender == owner, "not the owner");
        (bool ok, ) = owner.call{ value: address(this).balance }("");
        require(ok, "send failed");
    }

    receive() external payable {}
}

// GOOD: the owner is fixed in the constructor, and the one-time setup cannot be repeated.
contract ClosedVault {
    address public immutable owner;

    constructor() {
        owner = msg.sender;
    }

    function sweep() external {
        require(msg.sender == owner, "not the owner");
        (bool ok, ) = owner.call{ value: address(this).balance }("");
        require(ok, "send failed");
    }

    receive() external payable {}
}
