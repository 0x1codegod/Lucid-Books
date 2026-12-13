// @diagnostics
// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract OldSelfdestruct {
    function kill(address payable to) external {
        selfdestruct(to);
    }
}
