// @diagnostics
// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract OldDifficulty {
    function roll() external view returns (uint256) {
        return block.difficulty;
    }
}
