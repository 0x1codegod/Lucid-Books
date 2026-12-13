// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

// The ERC-20 standard: the common interface every fungible token follows, so wallets and exchanges can use any of them.
interface IERC20 {
    event Transfer(address indexed from, address indexed to, uint256 value);
    event Approval(address indexed owner, address indexed spender, uint256 value);

    function totalSupply() external view returns (uint256);
    function balanceOf(address account) external view returns (uint256);
    function transfer(address to, uint256 value) external returns (bool);
    function allowance(address owner, address spender) external view returns (uint256);
    function approve(address spender, uint256 value) external returns (bool);
    function transferFrom(address from, address to, uint256 value) external returns (bool);
}

error InsufficientBalance(address account, uint256 available, uint256 required);
error InsufficientAllowance(address spender, uint256 allowed, uint256 required);
error InvalidReceiver(address receiver);

contract LucidToken is IERC20 {
    string public name;
    string public symbol;
    uint8 public constant decimals = 18;     // 1 token = 10**18 of the smallest unit, like ether and wei

    uint256 public override totalSupply;
    mapping(address => uint256) public override balanceOf;
    mapping(address => mapping(address => uint256)) public override allowance;

    constructor(string memory tokenName, string memory tokenSymbol, uint256 initialSupply) {
        name = tokenName;
        symbol = tokenSymbol;
        _mint(msg.sender, initialSupply);
    }

    function transfer(address to, uint256 value) external override returns (bool) {
        _transfer(msg.sender, to, value);
        return true;
    }

    function approve(address spender, uint256 value) external override returns (bool) {
        allowance[msg.sender][spender] = value;
        emit Approval(msg.sender, spender, value);
        return true;
    }

    function transferFrom(address from, address to, uint256 value) external override returns (bool) {
        uint256 allowed = allowance[from][msg.sender];
        if (allowed < value) revert InsufficientAllowance(msg.sender, allowed, value);
        allowance[from][msg.sender] = allowed - value;        // spend the permission first
        _transfer(from, to, value);
        return true;
    }

    function burn(uint256 value) external {
        uint256 available = balanceOf[msg.sender];
        if (available < value) revert InsufficientBalance(msg.sender, available, value);
        balanceOf[msg.sender] = available - value;
        totalSupply -= value;
        emit Transfer(msg.sender, address(0), value);          // burning is shown as a transfer to the zero address
    }

    function _transfer(address from, address to, uint256 value) internal {
        if (to == address(0)) revert InvalidReceiver(to);
        uint256 available = balanceOf[from];
        if (available < value) revert InsufficientBalance(from, available, value);
        balanceOf[from] = available - value;
        balanceOf[to] += value;
        emit Transfer(from, to, value);
    }

    function _mint(address to, uint256 value) internal {
        totalSupply += value;
        balanceOf[to] += value;
        emit Transfer(address(0), to, value);                  // minting is shown as a transfer from the zero address
    }
}
