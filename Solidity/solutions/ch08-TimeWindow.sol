// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract TimeWindow {
    uint256 public hits;

    modifier onlyBetween(uint256 from, uint256 to) {
        require(block.timestamp >= from && block.timestamp <= to, "outside the window");
        _;
    }

    function hit(uint256 from, uint256 to) external onlyBetween(from, to) {
        hits++;
    }
}
