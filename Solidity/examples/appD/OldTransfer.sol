// @diagnostics
// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract OldTransfer {
    function payOld(address payable to) external {
        to.transfer(1 ether);                        // the style of the first edition
    }

    function sendOld(address payable to) external returns (bool) {
        return to.send(1 ether);
    }
}
