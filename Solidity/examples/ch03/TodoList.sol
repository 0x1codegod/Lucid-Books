// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract TodoList {
    struct Task {
        string text;
        bool done;
        uint64 createdAt;
    }

    // Every address has its own list. A mapping has no length and cannot be looped over.
    mapping(address => Task[]) private tasks;

    event TaskAdded(address indexed owner, uint256 indexed id, string text);
    event TaskDone(address indexed owner, uint256 indexed id);

    function add(string calldata text) external returns (uint256 id) {
        tasks[msg.sender].push(Task({ text: text, done: false, createdAt: uint64(block.timestamp) }));
        id = tasks[msg.sender].length - 1;
        emit TaskAdded(msg.sender, id, text);
    }

    function complete(uint256 id) external {
        Task storage task = tasks[msg.sender][id];   // reading past the end reverts
        task.done = true;
        emit TaskDone(msg.sender, id);
    }

    function count(address owner) external view returns (uint256) {
        return tasks[owner].length;
    }

    function get(address owner, uint256 id) external view returns (Task memory) {
        return tasks[owner][id];
    }

    function openCount(address owner) external view returns (uint256 open) {
        Task[] storage list = tasks[owner];
        for (uint256 i = 0; i < list.length; i++) {
            if (!list[i].done) open++;
        }
    }
}
