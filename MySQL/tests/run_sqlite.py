#!/usr/bin/env python3
"""Run every portable example in queries/ and solutions/ on SQLite and write/check the .out files.
Files tagged '-- @mysql-only' are skipped (their .out, if any, is hand-written and verified only by
verify/run_mysql.py against a real MySQL server).  Usage: run_sqlite.py [--update]"""
import sqlite3, sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
UPDATE = "--update" in sys.argv

def fresh_db():
    db = sqlite3.connect(":memory:")
    db.execute("PRAGMA foreign_keys = ON")
    db.executescript((ROOT / "tests/schema.sqlite.sql").read_text())
    db.executescript((ROOT / "sql/seed.sql").read_text())
    return db

def cell(v):
    if v is None: return "NULL"
    if isinstance(v, float):
        if abs(v * 100 - round(v * 100)) > 1e-6:
            raise ValueError(f"value {v!r} has more than 2 decimals; round it so MySQL and SQLite agree")
        return f"{v:.2f}"
    return str(v)

def table(cols, rows):
    if not rows: return "Empty set"
    num = [all(isinstance(r[i], (int, float)) or r[i] is None for r in rows) and any(r[i] is not None for r in rows) for i in range(len(cols))]
    body = [[cell(v) for v in r] for r in rows]
    w = [max(len(cols[i]), *(len(r[i]) for r in body)) for i in range(len(cols))]
    line = "+" + "+".join("-" * (x + 2) for x in w) + "+"
    def fmt(vals): return "| " + " | ".join(v.rjust(w[i]) if num[i] else v.ljust(w[i]) for i, v in enumerate(vals)) + " |"
    return "\n".join([line, fmt(cols), line, *(fmt(r) for r in body), line])

def statements(text):
    buf = ""
    for line in text.splitlines(keepends=True):
        if not buf.strip() and line.lstrip().startswith("--"): continue
        buf += line
        if sqlite3.complete_statement(buf):
            yield buf.strip(); buf = ""
    if buf.strip(): yield buf.strip()

def run(path):
    db = fresh_db(); outs = []
    for st in statements(path.read_text()):
        cur = db.execute(st)
        if cur.description:
            outs.append(table([d[0] for d in cur.description], cur.fetchall()))
    return "\n\n".join(outs)

bad = ran = skipped = 0
for path in sorted(list((ROOT / "queries").rglob("*.sql")) + list((ROOT / "solutions").glob("*.sql"))):
    if "-- @mysql-only" in path.read_text().splitlines()[0]:
        skipped += 1; continue
    out_path = path.with_suffix(".out")
    try:
        got = run(path)
    except Exception as e:
        print(f"FAIL {path.relative_to(ROOT)}: {e}"); bad += 1; continue
    ran += 1
    if UPDATE:
        if got: out_path.write_text(got + "\n")
        elif out_path.exists(): out_path.unlink()
    else:
        want = out_path.read_text().rstrip("\n") if out_path.exists() else ""
        if got != want:
            print(f"DIFF {path.relative_to(ROOT)}"); bad += 1
print(f"sqlite: {ran} portable files run, {skipped} mysql-only skipped, {bad} failing")
sys.exit(1 if bad else 0)
