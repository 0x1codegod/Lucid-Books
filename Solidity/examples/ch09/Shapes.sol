// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

library Utils {
    function toString(uint256 value) internal pure returns (string memory) {
        if (value == 0) return "0";
        uint256 temp = value;
        uint256 digits;
        while (temp != 0) {
            digits++;
            temp /= 10;
        }
        bytes memory buffer = new bytes(digits);
        while (value != 0) {
            digits -= 1;
            buffer[digits] = bytes1(uint8(48 + (value % 10)));
            value /= 10;
        }
        return string(buffer);
    }
}

using Utils for uint256;

// An interface lists functions without any code. Whoever implements it must provide them all.
interface IShape {
    function area() external view returns (uint256);
}

// An abstract contract may mix finished code with functions it leaves for its children.
abstract contract Shape is IShape {
    string public name;

    constructor(string memory shapeName) {
        name = shapeName;
    }

    function describe() external view returns (string memory) {
        return string.concat(name, " with area ", this.area().toString());
    }
}

contract Rectangle is Shape {
    uint256 internal width;
    uint256 internal height;

    constructor(uint256 w, uint256 h) Shape("Rectangle") {
        width = w;
        height = h;
    }

    function area() public view virtual override returns (uint256) {
        return width * height;
    }
}

contract Square is Rectangle {
    constructor(uint256 side) Rectangle(side, side) {}

    // Same area, but now the name says Square: change it after construction.
    function rename() external {
        name = "Square";
    }
}

// Code that depends on the interface works with any contract that implements it.
contract Surveyor {
    function totalArea(IShape[] calldata shapes) external view returns (uint256 total) {
        for (uint256 i = 0; i < shapes.length; i++) {
            total += shapes[i].area();
        }
    }
}
