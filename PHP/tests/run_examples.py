#!/usr/bin/env python3
"""Runs every PHP example and writes/checks its .out file.
  examples/**/*.php             run with `php` (CLI). Files starting with _ are includes: not run.
  examples/web/**/NAME.http     web example: requests are sent to PHP's built-in server:
                                  GET /path?query | POST /path a=1&b=2 | POST-JSON /path {"a":1} | reset-db
                                  (cookies are kept between requests; redirects are not followed)
  solutions/*.php               run with `php`.
Database examples use a throw-away SQLite copy of the lucid_shop database (rebuilt before each run).
Usage: run_examples.py [--update] [--only SUBSTRING] [--mysql DSN USER PASS]  (--mysql runs the DB examples on a real server)"""
import subprocess, sys, os, re, time, sqlite3, json, http.cookiejar, urllib.request, urllib.error, urllib.parse
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
args = sys.argv[1:]
UPDATE = "--update" in args
ONLY = args[args.index("--only") + 1] if "--only" in args else ""
MYSQL = args[args.index("--mysql") + 1: args.index("--mysql") + 4] if "--mysql" in args else None
BUILD = ROOT / "build"; BUILD.mkdir(exist_ok=True)
DB = BUILD / "lucid_shop.sqlite"

def reset_db():
    if MYSQL:
        subprocess.run(["mysql", "-e", "source " + str(ROOT.parent / "MySQL/sql/lucid_shop.sql")] + (["-u" + MYSQL[1]] if MYSQL[1] else []) + (["-p" + MYSQL[2]] if MYSQL[2] else []), check=True)
        return
    if DB.exists(): DB.unlink()
    c = sqlite3.connect(DB); c.executescript((ROOT / "data/lucid_shop.sqlite.sql").read_text()); c.commit(); c.close()

env = dict(os.environ, TZ="UTC", LC_ALL="C.UTF-8")
if MYSQL: env.update(LUCID_DSN=MYSQL[0], LUCID_USER=MYSQL[1], LUCID_PASS=MYSQL[2])
else: env.update(LUCID_DSN=f"sqlite:{DB}", LUCID_USER="", LUCID_PASS="")
PHPFLAGS = ["-d", "display_errors=stderr", "-d", "error_reporting=E_ALL", "-d", "date.timezone=UTC"]

def run_cli(path):
    reset_db()
    p = subprocess.run(["php", *PHPFLAGS, path.name], cwd=path.parent, capture_output=True, text=True, env=env, timeout=30)
    if p.returncode != 0 or p.stderr.strip():
        raise RuntimeError((p.stderr or "exit %d" % p.returncode).strip().splitlines()[0][:200])
    return p.stdout.rstrip("\n")

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None

def squash(body):
    body = re.sub(r">\s+<", "><", body.strip()); return re.sub(r"\s*\n\s*", " ", body)

def run_http(path):
    reset_db()
    srv = subprocess.Popen(["php", *PHPFLAGS, "-S", "127.0.0.1:8766", "-t", str(ROOT / "examples")], stdout=subprocess.DEVNULL, stderr=subprocess.PIPE, env=env, text=True)
    time.sleep(0.6); out = []
    try:
        jar = http.cookiejar.CookieJar()
        opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar), NoRedirect)
        csrf = ""
        for line in path.read_text().splitlines():
            line = line.strip().replace("{csrf}", csrf)
            if not line or line.startswith("#"): continue
            if line == "reset-db": reset_db(); continue
            verb, _, rest = line.partition(" ")
            url_path, _, payload = rest.partition(" ")
            data, headers = None, {}
            if verb == "POST": data = payload.encode(); headers["Content-Type"] = "application/x-www-form-urlencoded"
            elif verb == "POST-JSON": data = payload.encode(); headers["Content-Type"] = "application/json"
            elif verb != "GET": raise RuntimeError("bad request line: " + line)
            req = urllib.request.Request("http://127.0.0.1:8766" + url_path, data=data, headers=headers, method="GET" if verb == "GET" else "POST")
            try: r = opener.open(req, timeout=10); status, hdrs, body = r.status, r.headers, r.read().decode()
            except urllib.error.HTTPError as e: status, hdrs, body = e.code, e.headers, e.read().decode()
            label = f"{verb.replace('-JSON','')} {rest if verb != 'POST-JSON' else url_path + ' (JSON)'}"
            out.append(label.replace(csrf, "{csrf}") if csrf else label); out.append(f"-> {status}")
            if hdrs.get("Location"): out.append("Location: " + hdrs["Location"])
            for sc in hdrs.get_all("Set-Cookie") or []:
                sc = re.sub(r"PHPSESSID=[^;]+", "PHPSESSID=<id>", sc); sc = re.sub(r"(?i)expires=[^;]+", "expires=<date>", sc); sc = re.sub(r"Max-Age=\d+", "Max-Age=<n>", sc)
                out.append("Set-Cookie: " + sc)
            if hdrs.get("Content-Type", "").startswith("application/json"): out.append("Content-Type: application/json")
            m = re.search(r'name="csrf" value="([0-9a-f]{32,})"', body)
            if m: csrf = m.group(1)
            body = re.sub(r'(name="csrf" value=")[0-9a-f]{32,}', r'\1<token>', body)
            if body.strip(): out.append(squash(body))
            out.append("")
    finally:
        srv.terminate(); err = srv.stderr.read() if srv.stderr else ""
    bad = [l for l in err.splitlines() if re.search(r"(Warning|Notice|Deprecated|Fatal error|Parse error)", l)]
    if bad: raise RuntimeError(bad[0][:200])
    return "\n".join(out).rstrip("\n")

bad = n = 0
files = sorted(list((ROOT / "examples").rglob("*.php")) + list((ROOT / "examples").rglob("*.http")) + list((ROOT / "solutions").glob("*.php")) + list((ROOT / "solutions").glob("*.http")))
for f in files:
    if f.name.startswith("_") or f.name == "config.php" or ONLY not in str(f): continue
    if f.suffix == ".php" and "/web/" in f.as_posix(): continue          # web files run only through their .http script
    if f.suffix == ".php" and "/project/" in f.as_posix(): continue
    n += 1
    try: got = run_http(f) if f.suffix == ".http" else run_cli(f)
    except Exception as e: print(f"FAIL {f.relative_to(ROOT)}: {e}"); bad += 1; continue
    o = f.with_suffix(".out")
    if UPDATE:
        if got: o.write_text(got + "\n")
        elif o.exists(): o.unlink()
    else:
        want = o.read_text().rstrip("\n") if o.exists() else ""
        if got != want: print(f"DIFF {f.relative_to(ROOT)}\n  want: {want[:300]!r}\n  got:  {got[:300]!r}"); bad += 1
ver = subprocess.run(["php", "-r", "echo PHP_VERSION;"], capture_output=True, text=True).stdout
if not UPDATE and not bad and not ONLY:
    (ROOT / "tests/mysql-verified.txt" if MYSQL else ROOT / "tests/tested-with.txt").write_text(f"{ver}\n{n}\n{time.strftime('%Y-%m-%d')}\n")
print(f"examples: {n} run, {bad} failing  (php {ver}{', mysql' if MYSQL else ', sqlite'})")
sys.exit(1 if bad else 0)
