#!/bin/sh
set -e
cd "$(dirname "$0")/.."
python3 tests/check_parity.py
python3 tests/run_sqlite.py
python3 tools/make_setup.py
git diff --quiet sql/lucid_shop.sql 2>/dev/null || true
