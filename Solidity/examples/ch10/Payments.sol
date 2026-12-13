// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Payments {
    event Received(address indexed from, uint256 amount);
    event FallbackCalled(address indexed from, uint256 amount, bytes data);

    // receive: runs when ether arrives with NO data (a plain transfer).
    receive() external payable {
        emit Received(msg.sender, msg.value);
    }

    // fallback: runs when the data does not match any function, or when there is data and no receive.
    fallback() external payable {
        emit FallbackCalled(msg.sender, msg.value, msg.data);
    }

    // The recommended way to send ether: call, then CHECK the result.
    function pay(address payable to) external payable {
        (bool ok, ) = to.call{ value: msg.value }("");
        require(ok, "payment failed");
    }
}

// A contract with no receive or payable fallback refuses plain ether.
contract Stubborn {
    function ping() external pure returns (string memory) {
        return "pong";
    }
}
