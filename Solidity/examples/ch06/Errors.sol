// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

error InsufficientBalance(uint256 available, uint256 required);
error NotPositive();

contract Errors {
    mapping(address => uint256) public balance;

    function deposit() external payable {
        if (msg.value == 0) revert NotPositive();
        balance[msg.sender] += msg.value;
    }

    function withdraw(uint256 amount) external {
        uint256 available = balance[msg.sender];
        if (amount > available) revert InsufficientBalance(available, amount);
        balance[msg.sender] = available - amount;
        (bool ok, ) = msg.sender.call{ value: amount }("");
        require(ok, "transfer failed");
    }

    // require with a text message: simple, readable, but the text costs gas.
    function inverse(uint256 x) external pure returns (uint256) {
        require(x != 0, "x must not be zero");
        return 1000 / x;
    }

    // require with a custom error (works on compilers that support it, including this one).
    function mustBePositive(uint256 x) external pure {
        require(x > 0, NotPositive());
    }

    // assert is for things that must NEVER be false. A failing assert is a bug in the contract.
    function neverThirteen(uint256 x) external pure returns (uint256) {
        assert(x != 13);
        return x;
    }
}

contract Caller {
    // try/catch handles a failure in ANOTHER contract. It cannot catch failures inside this contract.
    function tryInverse(Errors target, uint256 x) external pure returns (string memory) {
        try target.inverse(x) {
            return "worked";
        } catch Error(string memory reason) {
            return string.concat("caught: ", reason);
        } catch (bytes memory) {
            return "caught something else";
        }
    }
}
