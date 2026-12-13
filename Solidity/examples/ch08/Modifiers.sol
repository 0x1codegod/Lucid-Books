// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Modifiers {
    address public owner = msg.sender;
    bool public paused;
    uint256 public counter;

    event Trace(string step);

    // A modifier wraps a function. The underscore _ is where the function's own code runs.
    modifier onlyOwner() {
        require(msg.sender == owner, "not the owner");
        _;
    }

    modifier whenNotPaused() {
        require(!paused, "paused");
        _;
    }

    // Modifiers can take parameters.
    modifier positive(uint256 x) {
        require(x > 0, "must be positive");
        _;
    }

    // Code can run both before and after the function body.
    modifier traced(string memory name) {
        emit Trace(string.concat(name, ": before"));
        _;
        emit Trace(string.concat(name, ": after"));
    }

    function pause() external onlyOwner {
        paused = true;
    }

    function unpause() external onlyOwner {
        paused = false;
    }

    // Several modifiers: separated by spaces, applied left to right.
    function bump(uint256 by) external whenNotPaused positive(by) traced("bump") {
        counter += by;
        emit Trace("body");
    }
}
