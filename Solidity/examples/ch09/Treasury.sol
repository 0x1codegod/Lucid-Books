// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

import "./Ownable.sol";

// "is Ownable" means: Treasury has everything Ownable has, and more.
contract Treasury is Ownable {
    event Received(address indexed from, uint256 amount);

    receive() external payable {
        emit Received(msg.sender, msg.value);
    }

    function withdraw(uint256 amount) external onlyOwner {
        (bool ok, ) = owner.call{ value: amount }("");
        require(ok, "send failed");
    }
}
