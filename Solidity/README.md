# Lucid Solidity, Revised Edition: companion code

Every contract in the book is a file here. Every **Transcript**, **Test results** and **What the compiler says** box is the recorded output of that file.

- `examples/chNN/` holds each chapter's contracts, with a `.steps` transcript script and its recorded `.out`.
- `examples/ch11` and `examples/ch14` also hold `.test.mjs` test files.
- `examples/appD/` holds old-style code and the compiler's messages about it.
- `solutions/` answers the "Apply" exercises.
- `tools/` is the small harness: `chain.mjs` (solc-js plus an in-process Ethereum VM), `steps.mjs`, `testkit.mjs`.

## Run it

Needs Node.js 22 or newer.

```
npm install
npm test                                   # compile everything, run every transcript and test
node tools/run.mjs examples/ch05/Lockbox.steps   # print one transcript
npm run update                             # re-record the .out files after you change an example
```

A compiler warning counts as a failure, except in files whose first line is `// @diagnostics`.

## What was and was not tested

Tested: every example compiled with the pinned `solc` and run on a local EVM (`tests/tested-with.txt`).
Gas figures are execution gas only.

## Licence

Code: MIT License (see the LICENSE file at the top of the repo). Book text: all rights reserved, Lucidity.

Questions and errata: codingshedrack@gmail.com
