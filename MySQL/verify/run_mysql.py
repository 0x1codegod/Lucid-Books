#!/usr/bin/env python3
"""Run EVERY example against a real MySQL (or MariaDB) server and compare with the .out files.
Needs the `mysql` command-line client.  Example:
    docker compose up -d
    python3 verify/run_mysql.py --host 127.0.0.1 --port 3307 --user root --password lucid
Add --update to rewrite the .out files from the real server (review the diff before publishing).
On success it writes verify/mysql-verified.txt with the server version; tools/build.py reads it."""
import argparse, subprocess, sys, re, datetime
from pathlib import Path
R = Path(__file__).resolve().parent.parent
ap = argparse.ArgumentParser()
for a, d in (("host", "127.0.0.1"), ("port", "3306"), ("user", "root"), ("password", "")): ap.add_argument("--" + a, default=d)
ap.add_argument("--update", action="store_true"); a = ap.parse_args()
base = ["mysql", f"-h{a.host}", f"-P{a.port}", f"-u{a.user}", f"-p{a.password}", "--table", "--force"]
def sql(text, db=None):
    p = subprocess.run(base + ([db] if db else []), input=text, capture_output=True, text=True)
    return p.stdout, p.stderr.replace("mysql: [Warning] Using a password on the command line interface can be insecure.\n", "")
def norm(s): return re.sub(r"[ \t]+", " ", s).strip()
version = sql("SELECT VERSION();")[0].split("\n")[-2:-1]
version = (version or ["?"])[0].strip("| ")
setup = (R / "sql/lucid_shop.sql").read_text()
bad = n = 0
files = sorted(list((R / "queries").rglob("*.sql")) + list((R / "solutions").glob("*.sql")))
for f in files:
    n += 1
    sql(setup)
    pre = "".join((R / m).read_text() + "\n" for m in re.findall(r"^-- @needs (\S+)", f.read_text(), re.M))
    if pre: sql("USE lucid_shop;\n" + pre)
    out, err = sql("USE lucid_shop;\n" + f.read_text())
    got = norm(out or "")
    errs = [l for l in err.splitlines() if l.startswith("ERROR")]
    outp = f.with_suffix(".out")
    if args_update := a.update:
        text = out.strip() or "\n".join(errs)
        if text: outp.write_text(text + "\n")
        elif outp.exists(): outp.unlink()
        continue
    want = outp.read_text().strip() if outp.exists() else ""
    if want.startswith("ERROR"):
        ok = bool(errs) and want.split(":")[0].split("(")[0] == errs[0].split(":")[0].split("(")[0]
    else:
        ok = not errs and (norm(want) == got or (want == "Empty set" and not got) or (not want and not got))
    if not ok:
        bad += 1; print("FAIL", f.relative_to(R), errs[:1] or "")
print(f"mysql {version}: {n} files, {bad} failing")
if not a.update and not bad:
    (R / "verify/mysql-verified.txt").write_text(f"{version}\n{datetime.date.today()}\n"); print("wrote verify/mysql-verified.txt")
sys.exit(1 if bad else 0)
