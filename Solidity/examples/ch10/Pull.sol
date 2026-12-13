// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// PUSH: the contract sends money to everybody in one loop. One bad receiver blocks all of it.
contract PushPayouts {
    address payable[] public winners;

    function addWinner(address payable w) external {
        winners.push(w);
    }

    function fund() external payable {}

    function payAll() external {
        uint256 share = address(this).balance / winners.length;
        for (uint256 i = 0; i < winners.length; i++) {
            (bool ok, ) = winners[i].call{ value: share }("");
            require(ok, "one payment failed");
        }
    }
}

// PULL: the contract only records what each person is owed. Each person collects their own.
contract PullPayouts {
    mapping(address => uint256) public owed;

    event Credited(address indexed to, uint256 amount);
    event Withdrawn(address indexed to, uint256 amount);

    function credit(address to) external payable {
        owed[to] += msg.value;
        emit Credited(to, msg.value);
    }

    function withdraw() external {
        uint256 amount = owed[msg.sender];
        require(amount > 0, "nothing owed");
        owed[msg.sender] = 0;                       // effects first ...
        (bool ok, ) = msg.sender.call{ value: amount }("");   // ... interaction last
        require(ok, "send failed");
        emit Withdrawn(msg.sender, amount);
    }
}

contract Refuser {
    // Rejects every payment.
    receive() external payable {
        revert("no thanks");
    }
}
