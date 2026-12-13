// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

interface IAnimal {
    function sound() external pure returns (string memory);
}

contract Dog is IAnimal {
    function sound() external pure override returns (string memory) {
        return "Woof";
    }
}

contract Cat is IAnimal {
    function sound() external pure override returns (string memory) {
        return "Meow";
    }
}

contract Zoo {
    function listen(IAnimal animal) external pure returns (string memory) {
        return animal.sound();
    }
}
