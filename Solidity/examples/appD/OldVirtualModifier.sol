// @diagnostics
// SPDX-License-Identifier: MIT
pragma solidity ^0.9.0;

contract OldVirtualModifier {
    modifier checked() virtual {
        _;
    }
}
