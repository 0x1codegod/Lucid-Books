# Lucid MySQL (Revised Edition): companion repo

Code for *Lucid MySQL* by Shedrack Okpako (Lucidity Press). Contact: codingshedrack@gmail.com

## Quick start
1. Install MySQL ([current GA/LTS version]) or use `docker compose up -d`.
2. Load the sample database: `mysql -u root -p < sql/lucid_shop.sql`
3. Open the book and run the queries in `queries/chNN/`, which are named in the listings.

## Folders
- `sql/` schema, seed data, and the one-file `lucid_shop.sql` (rebuild with `python3 tools/make_setup.py`)
- `queries/` every example in the book; `.out` files are the result tables shown in the book
- `solutions/` answers to the Apply exercises
- `tests/` SQLite checks for the portable examples (`run_sqlite.py`, `check_parity.py`)
- `verify/run_mysql.py` runs every example on a real MySQL/MariaDB and compares with the `.out` files
- `tools/build.py` builds the PDF

## Before you publish
1. `python3 tests/check_parity.py && python3 tests/run_sqlite.py`
2. Start MySQL, then `python3 verify/run_mysql.py --host 127.0.0.1 --port 3307 --user root --password lucid`
   (add `--update` once to replace the hand-written MySQL-only outputs with real ones, and review the diff).
3. Fill in the `[placeholders]` in `book/book.md` and `tools/build.py`, then `python3 tools/build.py`.
   When step 2 passes, the daggers disappear from the book and "Tested with" names your MySQL version.

Examples are tagged on their first line: `-- @mysql-only` (not run on SQLite) and `-- @needs file` (run this file first).
Code license: MIT License (see the LICENSE file at the top of the repo). The book text is not licensed for reuse.
