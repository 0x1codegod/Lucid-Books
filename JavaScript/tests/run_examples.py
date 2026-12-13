#!/usr/bin/env python3
"""Runs every example and writes/checks its .out file.
  examples/**/*.js    run with Node (ES modules). Files starting with _ are helper modules: not run.
  examples/**/*.html  run in headless Chrome; console.log output is captured. Optional NAME.steps file:
                        reload | click SEL | fill SEL TEXT | press SEL KEY | print SEL | html SEL | shot NAME
  solutions/*.js      run with Node.
Usage: run_examples.py [--update] [--only SUBSTRING]"""
import subprocess, sys, os, re, time
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
UPDATE = "--update" in sys.argv
ONLY = sys.argv[sys.argv.index("--only") + 1] if "--only" in sys.argv else ""
env = dict(os.environ, TZ="UTC", NODE_NO_WARNINGS="1", LC_ALL="C.UTF-8")
server = subprocess.Popen(["node", str(ROOT / "tools/devserver.js")], stdout=subprocess.DEVNULL, env=env)
time.sleep(0.8)
(ROOT / "build/img").mkdir(parents=True, exist_ok=True)

def run_node(path):
    p = subprocess.run(["node", path.name], cwd=path.parent, capture_output=True, text=True, env=env, timeout=20)
    if p.returncode != 0:
        raise RuntimeError((p.stderr or "").strip().splitlines()[-1] if p.stderr.strip() else "exit code %d" % p.returncode)
    return p.stdout.rstrip("\n")

_pw = None
def run_html(path):
    global _pw
    from playwright.sync_api import sync_playwright
    if _pw is None:
        _pw = sync_playwright().start(); _pw.browser = _pw.chromium.launch(executable_path="/usr/bin/google-chrome", args=["--no-sandbox", "--disable-gpu"])
    ctx = _pw.browser.new_context(viewport={"width": 700, "height": 500}, timezone_id="UTC", locale="en-US")
    pg = ctx.new_page(); out = []; errs = []
    pg.on("console", lambda m: out.append(m.text) if m.type in ("log", "info") else None)
    pg.on("pageerror", lambda e: errs.append(str(e)))
    rel = path.relative_to(ROOT).as_posix()
    pg.goto(f"http://localhost:8765/{rel}"); pg.wait_for_load_state("load"); pg.wait_for_timeout(400)
    steps = path.with_suffix(".steps")
    if steps.exists():
        for line in steps.read_text().splitlines():
            line = line.strip()
            if not line or line.startswith("#"): continue
            cmd, _, rest = line.partition(" ")
            if cmd == "click": pg.click(rest)
            elif cmd == "fill": sel, _, txt = rest.partition(" "); pg.fill(sel, txt)
            elif cmd == "press": sel, _, key = rest.partition(" "); pg.press(sel, key)
            elif cmd == "print": out.append(re.sub(r"[ \t]*\n[ \t]*", " | ", pg.inner_text(rest).strip()))
            elif cmd == "html": out.append(re.sub(r"\s+", " ", pg.eval_on_selector(rest, "e => e.outerHTML")).replace("> <", "><"))
            elif cmd == "reload": pg.reload(); pg.wait_for_load_state("load"); pg.wait_for_timeout(200)
            elif cmd == "wait": pg.wait_for_timeout(int(rest))
            elif cmd == "shot": pg.screenshot(path=str(ROOT / "build/img" / f"{rest}.png"), full_page=True)
            else: raise RuntimeError("unknown step " + line)
            pg.wait_for_timeout(60)
    ctx.close()
    if errs: raise RuntimeError("page error: " + errs[0])
    return "\n".join(out).rstrip("\n")

bad = n = 0
files = sorted(list((ROOT / "examples").rglob("*.js")) + list((ROOT / "examples").rglob("*.html")) + list((ROOT / "solutions").glob("*.js")) + list((ROOT / "solutions").glob("*.html")))
for f in files:
    if f.name.startswith("_") or ONLY not in str(f) or (f.suffix == ".js" and "/project/" in f.as_posix()): continue
    n += 1
    try: got = run_html(f) if f.suffix == ".html" else run_node(f)
    except Exception as e:
        print(f"FAIL {f.relative_to(ROOT)}: {e}"); bad += 1; continue
    o = f.with_suffix(".out")
    if UPDATE:
        if got: o.write_text(got + "\n")
        elif o.exists(): o.unlink()
    else:
        want = o.read_text().rstrip("\n") if o.exists() else ""
        if got != want: print(f"DIFF {f.relative_to(ROOT)}\n  want: {want[:200]!r}\n  got:  {got[:200]!r}"); bad += 1
_pw_version = _pw.browser.version if _pw else None
if _pw: _pw.browser.close(); _pw.stop()
server.terminate()
if not UPDATE and not bad and not ONLY:
    cv = _pw_version or "?"
    (ROOT / "tests/tested-with.txt").write_text(f"{subprocess.run(['node','-v'],capture_output=True,text=True).stdout.strip()}\n{cv}\n{n}\n{time.strftime('%Y-%m-%d')}\n")
print(f"examples: {n} run, {bad} failing  (node {subprocess.run(['node','-v'],capture_output=True,text=True).stdout.strip()})")
sys.exit(1 if bad else 0)
