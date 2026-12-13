// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Balances {
    mapping(address => uint256) public balances;

    function set(address who, uint256 amount) external {
        balances[who] = amount;
    }

    function reset(address who) external {
        delete balances[who];     // back to the default value, 0
    }
}
