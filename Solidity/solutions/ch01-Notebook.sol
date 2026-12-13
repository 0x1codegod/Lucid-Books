// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Notebook {
    string public note;

    function write(string calldata text) external {
        note = text;
    }
}
