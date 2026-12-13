// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Lockbox {
    // constant: fixed in the source code, costs no storage.
    uint256 public constant MIN_DEPOSIT = 0.01 ether;

    // immutable: set once, in the constructor, then baked into the code.
    address public immutable owner;
    uint256 public immutable unlockTime;

    constructor(uint256 lockSeconds) payable {
        require(msg.value >= MIN_DEPOSIT, "deposit too small");
        owner = msg.sender;
        unlockTime = block.timestamp + lockSeconds;
    }

    function timeLeft() external view returns (uint256) {
        return block.timestamp >= unlockTime ? 0 : unlockTime - block.timestamp;
    }

    function withdraw() external {
        require(msg.sender == owner, "not the owner");
        require(block.timestamp >= unlockTime, "still locked");
        (bool ok, ) = owner.call{ value: address(this).balance }("");
        require(ok, "send failed");
    }
}
