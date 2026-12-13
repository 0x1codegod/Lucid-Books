#!/usr/bin/env python3
"""Render every example in a real browser, check for overflow and console errors,
and save screenshots used in the book.  Run: python3 tools/shots.py"""
import sys
from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "build" / "img"
OUT.mkdir(parents=True, exist_ok=True)
SKIP = {"exercises/bug-hunt/broken.html"}
errors = []

def main():
    with sync_playwright() as p:
        b = p.chromium.launch(executable_path="/usr/bin/google-chrome", args=["--no-sandbox"])
        for path in sorted(ROOT.rglob("*.html")):
            rel = str(path.relative_to(ROOT))
            if rel.startswith("build/") or rel in SKIP:
                continue
            for width in (390, 1280):
                pg = b.new_page(viewport={"width": width, "height": 800})
                msgs = []
                pg.on("console", lambda m: msgs.append(m.text) if m.type == "error" else None)
                pg.on("requestfailed", lambda r: msgs.append("request failed: " + r.url))
                pg.goto(path.as_uri())
                sw = pg.evaluate("document.documentElement.scrollWidth")
                if sw > width + 1:
                    errors.append(f"{rel} @ {width}px overflows horizontally ({sw}px)")
                for m in msgs:
                    errors.append(f"{rel} @ {width}px: {m}")
                name = rel.replace("/", "_").replace(".html", "")
                if rel == "project/index.html" or width == 390 and False:
                    pg.screenshot(path=str(OUT / f"{name}_{width}.png"), full_page=True)
                elif width == 1280:
                    pg.set_viewport_size({"width": 640, "height": 100})
                    h = pg.evaluate("document.body.getBoundingClientRect().bottom") + 16
                    h = int(min(max(h, 60), 600))
                    pg.set_viewport_size({"width": 640, "height": h})
                    pg.screenshot(path=str(OUT / f"{name}.png"), clip={"x": 0, "y": 0, "width": 640, "height": h})
                pg.close()
        # unstyled project: block the stylesheet
        pg = b.new_page(viewport={"width": 560, "height": 800})
        pg.route("**/*.css", lambda r: r.abort())
        pg.goto((ROOT / "project/index.html").as_uri())
        pg.screenshot(path=str(OUT / "project_unstyled.png"), clip={"x": 0, "y": 0, "width": 560, "height": 760}, full_page=True)
        pg.close()
        # keyboard: first Tab stop must be the skip link
        pg = b.new_page(viewport={"width": 1280, "height": 800})
        pg.goto((ROOT / "project/index.html").as_uri())
        pg.keyboard.press("Tab")
        first = pg.evaluate("document.activeElement.className")
        if first != "skip-link":
            errors.append(f"first Tab stop is '{first}', expected skip-link")
        # broken vs fixed bug hunt
        b.close()
    for e in errors:
        print("FAIL", e)
    print("browser checks:", "FAILED" if errors else "all passed")
    sys.exit(1 if errors else 0)

main()
