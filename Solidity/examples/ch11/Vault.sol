// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

error InsufficientBalance(uint256 available, uint256 required);

contract Vault {
    mapping(address => uint256) public balances;

    event Deposited(address indexed who, uint256 amount);
    event Withdrawn(address indexed who, uint256 amount);

    function deposit() external payable {
        balances[msg.sender] += msg.value;
        emit Deposited(msg.sender, msg.value);
    }

    function withdraw(uint256 amount) external {
        uint256 available = balances[msg.sender];
        if (amount > available) revert InsufficientBalance(available, amount);
        balances[msg.sender] = available - amount;
        (bool ok, ) = msg.sender.call{ value: amount }("");
        require(ok, "send failed");
        emit Withdrawn(msg.sender, amount);
    }
}
