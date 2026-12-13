// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Globals {
    function sender() external view returns (address) {
        return msg.sender;           // who is calling me right now
    }

    function paid() external payable returns (uint256) {
        return msg.value;            // wei sent with this call; only payable functions may receive it
    }

    function now_() external view returns (uint256) {
        return block.timestamp;      // seconds since 1 January 1970 (Unix time)
    }

    function blockNumber() external view returns (uint256) {
        return block.number;
    }

    function chain() external view returns (uint256) {
        return block.chainid;        // 1 is Ethereum mainnet
    }

    function origin() external view returns (address) {
        return tx.origin;            // the account that started the whole transaction (see Chapter 12)
    }

    function hash(string calldata text) external pure returns (bytes32) {
        return keccak256(bytes(text));
    }
}
