#!/usr/bin/env python3
"""Lucid Foundations: static checks for every HTML example.

This is NOT the W3C validator. It checks the habits the book teaches:
doctype, lang, charset, viewport, title, one h1, image alt text, unique ids,
labelled form controls, typed buttons and links to local files that exist.
Run:  python3 tests/check.py
"""
import sys
from pathlib import Path
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent.parent
EXPECTED_TO_FAIL = {"exercises/bug-hunt/broken.html"}


def check(path):
    problems = []
    raw = path.read_text(encoding="utf-8")
    if not raw.lstrip().lower().startswith("<!doctype html>"):
        problems.append("missing <!DOCTYPE html>")
    soup = BeautifulSoup(raw, "html.parser")
    html = soup.find("html")
    if not html or not html.get("lang"):
        problems.append("missing lang on <html>")
    if not soup.find("meta", charset=True):
        problems.append("missing <meta charset>")
    if not soup.find("meta", attrs={"name": "viewport"}):
        problems.append("missing viewport meta")
    title = soup.find("title")
    if not title or not title.get_text(strip=True):
        problems.append("missing or empty <title>")
    if len(soup.find_all("h1")) != 1:
        problems.append("page should have exactly one <h1>")
    for img in soup.find_all("img"):
        if img.get("alt") is None:
            problems.append(f"img without alt: {img.get('src')}")
    ids = [t["id"] for t in soup.find_all(id=True)]
    for i in sorted({x for x in ids if ids.count(x) > 1}):
        problems.append(f"duplicate id: {i}")
    label_for = {l.get("for") for l in soup.find_all("label") if l.get("for")}
    for c in soup.find_all(["input", "select", "textarea"]):
        if c.name == "input" and c.get("type") in ("submit", "hidden", "button"):
            continue
        wrapped = c.find_parent("label") is not None
        if not wrapped and c.get("id") not in label_for:
            problems.append(f"form control without label: name={c.get('name')}")
    for b in soup.find_all("button"):
        if not b.get("type"):
            problems.append("button without type")
    for tag, attr in (("a", "href"), ("img", "src"), ("link", "href")):
        for t in soup.find_all(tag):
            v = t.get(attr)
            if not v or v.startswith(("http", "#", "mailto:")):
                continue
            if not (path.parent / v.split("#")[0]).exists():
                problems.append(f"missing file: {v}")
    return problems


def main():
    failed = 0
    for path in sorted(ROOT.rglob("*.html")):
        rel = str(path.relative_to(ROOT))
        if rel.startswith("build/"):
            continue
        problems = check(path)
        expected = rel in EXPECTED_TO_FAIL
        ok = (not problems) if not expected else bool(problems)
        print(("PASS " if ok else "FAIL ") + rel + ("  (expected to fail: " + "; ".join(problems) + ")" if expected else ""))
        if not ok:
            failed += 1
            for p in problems:
                print("     -", p)
    print(f"\n{failed} failing file(s)")
    sys.exit(1 if failed else 0)


if __name__ == "__main__":
    main()
