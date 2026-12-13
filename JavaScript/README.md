# Lucid JavaScript (Revised Edition): companion repo

Code for *Lucid JavaScript* by Shedrack Okpako (Lucidity Press). Contact: codingshedrack@gmail.com

## Run the examples
- **Chapters 1-8, 11-13 (`.js`):** `cd examples/ch02 && node 01-let-const.js` (Node [current LTS version]; the folder has `"type": "module"`).
- **Browser examples (`.html`):** start the practice server and open the page:
  `node tools/devserver.js` then visit `http://localhost:8765/examples/ch09/01-select.html` (open the console with F12).
- Files starting with `_` are helper files that other examples load.

## Folders
- `examples/` every example in the book; the `.out` file beside each one is the output shown in the book
- `solutions/` answers to the Apply exercises
- `data/` JSON files the fetch examples load
- `tests/run_examples.py` runs everything (Node and headless Chrome) and checks the `.out` files
- `tools/build.py` builds the PDF; `tools/devserver.js` is the practice server

## Before you publish
1. `python3 tests/run_examples.py` (needs Node and Chrome; writes `tests/tested-with.txt`)
2. Fill in `[placeholders]` in `book/book.md` and `tools/build.py` (versions, dates, errata URL, reviewers, license).
3. `python3 tools/build.py`

Sidecar `NAME.steps` files script a browser example: `click SEL`, `fill SEL text`, `press SEL Key`, `print SEL`, `reload`, `wait ms`, `shot name`.
Code license: MIT License (see the LICENSE file at the top of the repo). The book text is not licensed for reuse.
