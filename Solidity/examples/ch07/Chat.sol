// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Chat {
    // "indexed" parameters (up to three) can be searched for by apps that read the logs.
    // Parameters that are not indexed are stored in the log's data and are cheaper to emit.
    event Message(address indexed from, string text, uint256 sentAt);
    event Joined(address indexed who);

    mapping(address => bool) public isMember;

    function join() external {
        require(!isMember[msg.sender], "already joined");
        isMember[msg.sender] = true;
        emit Joined(msg.sender);
    }

    function say(string calldata text) external {
        require(isMember[msg.sender], "join first");
        emit Message(msg.sender, text, block.timestamp);
    }
}
