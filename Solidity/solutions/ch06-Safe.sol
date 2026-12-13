// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

error TooMuch(uint256 available, uint256 requested);

contract Safe {
    mapping(address => uint256) public balance;

    function deposit() external payable {
        balance[msg.sender] += msg.value;
    }

    function withdraw(uint256 amount) external {
        uint256 available = balance[msg.sender];
        if (amount > available) revert TooMuch(available, amount);
        balance[msg.sender] = available - amount;
        (bool ok, ) = msg.sender.call{ value: amount }("");
        require(ok, "send failed");
    }
}
