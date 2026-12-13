// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// BAD: the work grows with the number of recipients. Past some size no transaction can ever finish.
contract LoopForever {
    uint256 public recipients;
    mapping(uint256 => uint256) public paid;

    // Stand-in for "people have signed up": anyone can make the list longer.
    function signUp(uint256 howMany) external {
        recipients += howMany;
    }

    function payoutAll() external {
        for (uint256 i = 0; i < recipients; i++) {
            paid[i] = 1;                    // one storage write per recipient
        }
    }
}

// BETTER: do a bounded slice of the work per call, and remember where you stopped.
contract PagedPayout {
    uint256 public recipients;
    uint256 public next;
    mapping(uint256 => uint256) public paid;

    function signUp(uint256 howMany) external {
        recipients += howMany;
    }

    function payoutBatch(uint256 batchSize) external returns (uint256 doneTo) {
        uint256 end = next + batchSize;
        if (end > recipients) end = recipients;
        for (uint256 i = next; i < end; i++) {
            paid[i] = 1;
        }
        next = end;
        return end;
    }
}
