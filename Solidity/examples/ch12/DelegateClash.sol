// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract Logic {
    uint256 public value;

    function set(uint256 newValue) external {
        value = newValue;
    }
}

// delegatecall runs ANOTHER contract's code on THIS contract's storage, slot by slot.
// So the storage layouts must match exactly.
contract GoodProxy {
    uint256 public value;        // slot 0: same as Logic.value
    address public logic;        // slot 1

    constructor(address logicAddress) {
        logic = logicAddress;
    }

    fallback() external {
        (bool ok, ) = logic.delegatecall(msg.data);
        require(ok, "call failed");
    }
}

contract BadProxy {
    address public logic;        // slot 0: Logic.value would overwrite THIS
    uint256 public value;        // slot 1

    constructor(address logicAddress) {
        logic = logicAddress;
    }

    fallback() external {
        (bool ok, ) = logic.delegatecall(msg.data);
        require(ok, "call failed");
    }
}
