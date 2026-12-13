// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Greeter {
    string public greeting = "Hello";

    function setGreeting(string calldata newGreeting) external {
        greeting = newGreeting;
    }

    function greet(string calldata name) external view returns (string memory) {
        return string.concat(greeting, ", ", name, "!");
    }
}
