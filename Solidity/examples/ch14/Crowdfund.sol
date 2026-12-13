// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

error CampaignClosed();
error CampaignStillRunning();
error GoalNotReached(uint256 raised, uint256 goal);
error GoalReached();
error NotCreator(address caller);
error NothingToRefund();
error AlreadyClaimed();
error ZeroContribution();
error TransferFailed();

contract Crowdfund {
    address public immutable creator;
    uint256 public immutable goal;
    uint256 public immutable deadline;

    uint256 public totalRaised;
    bool public claimed;
    mapping(address => uint256) public contributions;

    event Contributed(address indexed backer, uint256 amount, uint256 totalRaised);
    event Claimed(address indexed creator, uint256 amount);
    event Refunded(address indexed backer, uint256 amount);

    constructor(uint256 goalWei, uint256 durationSeconds) {
        creator = msg.sender;
        goal = goalWei;
        deadline = block.timestamp + durationSeconds;
    }

    function contribute() external payable {
        if (block.timestamp >= deadline) revert CampaignClosed();
        if (msg.value == 0) revert ZeroContribution();
        contributions[msg.sender] += msg.value;
        totalRaised += msg.value;
        emit Contributed(msg.sender, msg.value, totalRaised);
    }

    // The creator collects the money, but only after the deadline and only if the goal was met.
    function claim() external {
        if (msg.sender != creator) revert NotCreator(msg.sender);
        if (block.timestamp < deadline) revert CampaignStillRunning();
        if (totalRaised < goal) revert GoalNotReached(totalRaised, goal);
        if (claimed) revert AlreadyClaimed();
        claimed = true;                                              // effects first
        emit Claimed(creator, totalRaised);
        (bool ok, ) = creator.call{ value: totalRaised }("");        // interaction last
        if (!ok) revert TransferFailed();
    }

    // If the deadline passed and the goal was missed, every backer can take their own money back.
    function refund() external {
        if (block.timestamp < deadline) revert CampaignStillRunning();
        if (totalRaised >= goal) revert GoalReached();
        uint256 amount = contributions[msg.sender];
        if (amount == 0) revert NothingToRefund();
        contributions[msg.sender] = 0;
        emit Refunded(msg.sender, amount);
        (bool ok, ) = msg.sender.call{ value: amount }("");
        if (!ok) revert TransferFailed();
    }

    function timeLeft() external view returns (uint256) {
        return block.timestamp >= deadline ? 0 : deadline - block.timestamp;
    }
}
