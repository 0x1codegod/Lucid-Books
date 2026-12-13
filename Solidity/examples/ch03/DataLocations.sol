// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract DataLocations {
    uint256[] public numbers = [1, 2, 3];

    // memory: a temporary COPY. Changing it leaves the stored array alone.
    function changeCopy() external view returns (uint256[] memory) {
        uint256[] memory copy = numbers;
        copy[0] = 99;
        return copy;
    }

    // storage: a reference to the stored array itself. Changing it changes the blockchain state.
    function changeStored() external {
        uint256[] storage ref = numbers;
        ref[0] = 99;
    }

    // calldata: read-only input that is not copied. The cheapest choice for external functions.
    function sum(uint256[] calldata values) external pure returns (uint256 total) {
        for (uint256 i = 0; i < values.length; i++) {
            total += values[i];
        }
    }

    // memory arrays have a fixed size that you choose when you create them.
    function squares(uint256 n) external pure returns (uint256[] memory) {
        uint256[] memory result = new uint256[](n);
        for (uint256 i = 0; i < n; i++) {
            result[i] = (i + 1) * (i + 1);
        }
        return result;
    }

    function length() external view returns (uint256) {
        return numbers.length;
    }

    function push(uint256 value) external {
        numbers.push(value);
    }

    function pop() external {
        numbers.pop();
    }
}
