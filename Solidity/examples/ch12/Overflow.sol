// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// BAD: "unchecked" turns off the overflow safety net. A huge quantity multiplied by the price wraps round to 0.
contract UncheckedShop {
    uint256 public immutable price;
    mapping(address => uint256) public items;

    constructor(uint256 itemPrice) {
        price = itemPrice;
    }

    function buy(uint256 quantity) external payable {
        uint256 cost;
        unchecked {
            cost = price * quantity;
        }
        require(msg.value >= cost, "not enough ether");
        items[msg.sender] += quantity;
    }
}

// GOOD: leave arithmetic checked unless you can PROVE it cannot overflow.
contract CheckedShop {
    uint256 public immutable price;
    mapping(address => uint256) public items;

    constructor(uint256 itemPrice) {
        price = itemPrice;
    }

    function buy(uint256 quantity) external payable {
        uint256 cost = price * quantity;
        require(msg.value >= cost, "not enough ether");
        items[msg.sender] += quantity;
    }
}
