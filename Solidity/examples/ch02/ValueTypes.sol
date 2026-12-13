// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract ValueTypes {
    enum Level { Low, Medium, High }

    bool public isOpen = true;
    uint8 public small = 250;
    int256 public negative = -42;
    address public deployer = msg.sender;
    bytes32 public tag = "lucid";
    Level public level = Level.Medium;

    // Checked arithmetic: since 0.8.0 an overflow reverts instead of wrapping around.
    function addSmall(uint8 x) external view returns (uint8) {
        return small + x;
    }

    // unchecked { } switches the safety net off. Only do this when you can prove it is safe.
    function addWrapping(uint8 x) external view returns (uint8) {
        unchecked {
            return small + x;
        }
    }

    function divide(uint256 a, uint256 b) external pure returns (uint256) {
        return a / b;     // integer division: 7 / 2 is 3; dividing by zero reverts
    }

    function units() external pure returns (uint256 oneEther, uint256 oneGwei, uint256 twoDays) {
        return (1 ether, 1 gwei, 2 days);
    }

    function setLevel(Level newLevel) external {
        level = newLevel;
    }

    function isHigh() external view returns (bool) {
        return level == Level.High && isOpen;
    }
}
