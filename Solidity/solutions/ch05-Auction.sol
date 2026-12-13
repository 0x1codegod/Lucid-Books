// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Auction {
    uint256 public immutable endTime;

    constructor(uint256 durationSeconds) {
        endTime = block.timestamp + durationSeconds;
    }

    function isOpen() external view returns (bool) {
        return block.timestamp < endTime;
    }
}
