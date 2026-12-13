// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// A "free function" lives outside any contract. It cannot touch contract storage.
function double(uint256 x) pure returns (uint256) {
    return x * 2;
}

contract Functions {
    uint256 public stored = 10;

    // pure: promises not to read or change state.
    function add(uint256 a, uint256 b) public pure returns (uint256) {
        return a + b;
    }

    // view: promises not to change state.
    function storedPlus(uint256 x) external view returns (uint256) {
        return stored + x;
    }

    // external: callable from outside only. public: from outside and inside.
    function addThree(uint256 a, uint256 b, uint256 c) external pure returns (uint256) {
        return add(add(a, b), c);
    }

    // Named return variables: assign them, or return values explicitly.
    function divmod(uint256 a, uint256 b) external pure returns (uint256 quotient, uint256 remainder) {
        quotient = a / b;
        remainder = a % b;
    }

    function minMax(uint256[] calldata xs) external pure returns (uint256 lowest, uint256 highest) {
        lowest = type(uint256).max;
        for (uint256 i = 0; i < xs.length; i++) {
            if (xs[i] < lowest) lowest = xs[i];
            if (xs[i] > highest) highest = xs[i];
        }
        return (lowest, highest);
    }

    // Overloading: same name, different parameter types.
    function describe(uint256) external pure returns (string memory) {
        return "a number";
    }

    function describe(string calldata) external pure returns (string memory) {
        return "some text";
    }

    function useFree(uint256 x) external pure returns (uint256) {
        return double(x);
    }

    // internal and private functions cannot be called from outside.
    function secretHelper() private pure returns (uint256) {
        return 42;
    }

    function revealSecret() external pure returns (uint256) {
        return secretHelper();
    }

    // A state-changing function has no view/pure keyword.
    function setStored(uint256 value) external {
        stored = value;
    }
}
