// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract AgeAndSize {
    enum Size { Small, Medium, Large }

    function isAdult(uint8 age) external pure returns (bool) {
        return age >= 18;
    }

    function price(Size size) external pure returns (uint256) {
        if (size == Size.Small) return 1 ether;
        if (size == Size.Medium) return 2 ether;
        return 3 ether;
    }
}
