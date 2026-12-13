// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Addresses {
    function balanceOf(address who) external view returns (uint256) {
        return who.balance;          // the ether held by an address, in wei
    }

    function myBalance() external view returns (uint256) {
        return address(this).balance;
    }

    function isContract(address who) external view returns (bool) {
        return who.code.length > 0;  // accounts have no code; contracts do
    }

    function whoCalled() external view returns (address sender, address self) {
        return (msg.sender, address(this));
    }

    function toPayable(address plain) external pure returns (address payable) {
        return payable(plain);       // you must say so on purpose before you can send ether to it
    }
}
