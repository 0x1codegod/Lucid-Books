#!/usr/bin/env python3
"""The SQLite test schema must have the same tables and columns as the MySQL schema."""
import re, sqlite3, sys
from pathlib import Path
R = Path(__file__).resolve().parent.parent
my = {}
for name, body in re.findall(r"CREATE TABLE (\w+) \((.*?)\n\) ENGINE", (R/"sql/schema.mysql.sql").read_text(), re.S):
    my[name] = [l.split()[0] for l in body.splitlines() if l.strip() and l.split()[0] not in ("PRIMARY","UNIQUE","KEY","CONSTRAINT")]
db = sqlite3.connect(":memory:"); db.executescript((R/"tests/schema.sqlite.sql").read_text())
lite = {t: [r[1] for r in db.execute(f"PRAGMA table_info({t})")] for (t,) in db.execute("select name from sqlite_master where type='table' and name not like 'sqlite_%'")}
ok = my == lite
print("schema parity:", "ok" if ok else f"MISMATCH\n mysql={my}\n sqlite={lite}")
sys.exit(0 if ok else 1)
