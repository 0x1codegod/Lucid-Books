#!/usr/bin/env python3
"""Build Lucid Foundations PDF from book/book.md. Code listings are pulled from the repo files,
so the book and the repo cannot drift apart.  Run: python3 tools/build.py"""
import re, html
from pathlib import Path
import markdown
from bs4 import BeautifulSoup
from pygments import highlight
from pygments.lexers import get_lexer_by_name
from pygments.formatters import HtmlFormatter
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parent.parent
BUILD = ROOT / "build"
fmt = HtmlFormatter(cssclass="hl", style="default")
tokens = {}

VER = ROOT / "verify" / "mysql-verified.txt"
verified = VER.read_text().split("\n")[0] if VER.exists() else None
stats = {"portable": 0, "pending": 0}

def sql_block(m):
    rel = m.group(1)
    f = ROOT / rel
    raw = f.read_text(encoding="utf-8")
    only = raw.splitlines()[0].strip() == "-- @mysql-only"
    code = "\n".join(l for l in raw.splitlines() if not l.startswith("-- @")).strip()
    parts = [f'<figure class="code"><figcaption>{html.escape(rel)}</figcaption>{highlight(code, get_lexer_by_name("mysql"), fmt)}</figure>']
    out = f.with_suffix(".out")
    if out.exists():
        dag = ""
        if only:
            if not verified: dag = " &dagger;"; stats["pending"] += 1
        else: stats["portable"] += 1
        parts.append(f'<figure class="out"><figcaption>Output{dag}</figcaption><pre>{html.escape(out.read_text().rstrip())}</pre></figure>')
    key = f"@@@T{len(tokens)}@@@"
    tokens[key] = '<div class="pair">' + "".join(parts) + "</div>"
    return key

md = (ROOT / "book" / "book.md").read_text(encoding="utf-8")
md = re.sub(r"^@@sql (\S+)$", sql_block, md, flags=re.M)
n_only = len([p for p in (ROOT/"queries").rglob("*.sql") if p.read_text().splitlines()[0].strip()=="-- @mysql-only"])
n_all = len(list((ROOT/"queries").rglob("*.sql"))) + len(list((ROOT/"solutions").glob("*.sql")))
if verified:
    status = f"**Tested with:** every query in this book was run on **MySQL {verified}** with the repo's `verify/run_mysql.py` (verified {VER.read_text().split(chr(10))[1]}) and the portable queries were also run on SQLite {__import__('sqlite3').sqlite_version} by `tests/run_sqlite.py`. All {n_all} files in the repo passed."
else:
    status = f"**Tested with:** [MySQL version and date: fill in after running `verify/run_mysql.py`]. **Status of this build:** {n_all - n_only} of the {n_all} example files are portable SQL and their results are produced by running them on SQLite {__import__('sqlite3').sqlite_version} (`tests/run_sqlite.py`). {n_only} files use MySQL-only features. Their output tables are marked with a dagger (&dagger;) because they have **not yet been run on a MySQL server**. Run `verify/run_mysql.py` against your pinned MySQL, then rebuild, to confirm every example and remove the daggers."
md = md.replace("@@status", status)
body = markdown.markdown(md, extensions=["tables", "fenced_code", "sane_lists"])
for k, v in tokens.items():
    body = body.replace(f"<p>{k}</p>", v)
assert "@@" not in body, "unresolved directive"
soup = BeautifulSoup(body, "html.parser")
for bq in soup.find_all("blockquote"):
    s = bq.find("strong")
    label = s.get_text().rstrip(":").lower() if s else ""
    bq["class"] = ["callout", {"try it": "try", "tip": "tip", "warning": "warn", "version note": "ver", "phone users": "tip"}.get(label, "tip")]
body = str(soup)
# About the author goes on page 2, right after the cover
import base64
_m = re.search(r'<h1[^>]*>\s*About the author\s*</h1>', body)
about = body[_m.start():]
body = body[:_m.start()]
_img = base64.b64encode((ROOT.parent / "assets" / "author.jpg").read_bytes()).decode()
about = re.sub(r'<div class="author-photo">.*?</div>', f'<img class="author-img" src="data:image/jpeg;base64,{_img}" alt="Shedrack Okpako">', about, flags=re.S)

cover = """
<section class="cover"><div class="cover-inner">
  <div class="series">LUCID PROGRAMMING SERIES</div>
  <h1 class="cover-title">LUCID<br>MYSQL</h1>
  <div class="cover-sub">Databases &amp; SQL</div>
  <p class="cover-tag">Ask a database real questions, step by step.</p>
  <div class="badge">Revised Edition</div>
  <div class="cover-author">SHEDRACK OKPAKO</div>
</div></section>
<section class="front">
  <h2 class="front-title">Lucid MySQL</h2>
  <p><strong>Revised Edition</strong>, 2026<br>(first published 2022 as <em>Lucid SQL: a relational DB query book</em>)</p>
  <p>Shedrack Okpako<br>Lucidity Press</p>
  <p>&copy; 2022, 2026 Shedrack Okpako. All rights reserved. No part of this book may be reproduced without permission from the author, except for brief quotations in reviews.</p>
  <p>The code examples in the companion repository are released under the MIT License (see the LICENSE file in the repo). The book text is not.</p>
  <p>Contact: codingshedrack@gmail.com</p>
  <p>Companion code, errata and updates: https://github.com/0x1codegod/Lucid-Books/tree/main/MySQL</p>
  <p class="small">All people, emails and products in the Lucid Shop sample database are fictional.</p>
  <h3>Contents</h3>
  <ol class="toc">
    <li>Set up and look around</li><li>Reading data</li><li>Filtering rows</li><li>Functions, grouping and subqueries</li><li>Joining tables</li><li>Changing data safely</li><li>Building your own tables</li><li>Looking after a database</li></ol><p class="small">Appendices: quick reference, answers, tested-with and errata.</p><ol style="display:none">
  </ol>
</section>
"""
_head, _tail = cover.split('<section class="front">', 1)
cover = _head + '<section class="front about-page">' + about + '</section>\n<section class="front">' + _tail
css = """
.pair { page-break-inside: avoid; } figure.out { margin: -6pt 0 8pt; page-break-inside: avoid; } figure.out figcaption { font: 600 7.4pt Liberation Mono, monospace; background: #475569; color: #fff; padding: 2pt 7pt; border-radius: 3pt 3pt 0 0; display: inline-block; } figure.out pre { margin-top: 0; border-radius: 0 3pt 3pt 3pt; background: #f1f5f9; font-size: 7pt; }
.author-photo { width: 38mm; height: 38mm; border-radius: 50%; background: #eef2ff; border: 1pt dashed #1d4ed8; color: #1d4ed8; font-size: 8pt; text-align: center; display: flex; align-items: center; justify-content: center; margin: 6pt 0 10pt; }
.author-photo { width: 38mm; height: 38mm; border-radius: 50%; background: #eef2ff; border: 1pt dashed #1d4ed8; color: #1d4ed8; font-size: 8pt; text-align: center; display: flex; align-items: center; justify-content: center; margin: 6pt 0 10pt; }
@page { size: A5; margin: 16mm 14mm 18mm 14mm;
  @bottom-center { content: counter(page); font: 8pt 'Open Sans', sans-serif; color: #6b7280; } }
@page :first { margin: 0; @bottom-center { content: none; } }
@page front { @bottom-center { content: none; } }
html { font-family: 'Open Sans', 'DejaVu Sans', sans-serif; font-size: 9.6pt; line-height: 1.5; color: #1f2937; }
body { margin: 0; }
h1 { font-size: 21pt; color: #0f172a; margin: 0 0 8pt; page-break-before: always; border-bottom: 3pt solid #1d4ed8; padding-bottom: 5pt; }
h2 { font-size: 13pt; color: #1d4ed8; margin: 16pt 0 5pt; page-break-after: avoid; }
h3 { font-size: 10.5pt; margin: 12pt 0 4pt; page-break-after: avoid; }
p, li { orphans: 3; widows: 3; }
code { font-family: 'Liberation Mono', 'DejaVu Sans Mono', monospace; font-size: 8.4pt; background: #eef2ff; padding: 0 2pt; border-radius: 2pt; }
pre { font-family: 'Liberation Mono', 'DejaVu Sans Mono', monospace; font-size: 7.6pt; line-height: 1.35; white-space: pre-wrap; word-break: break-word; background: #f8fafc; border: .6pt solid #cbd5e1; border-radius: 3pt; padding: 5pt 7pt; margin: 4pt 0 8pt; page-break-inside: avoid; }
pre code { background: none; padding: 0; font-size: inherit; }
figure { margin: 8pt 0; }
figure.code { page-break-inside: avoid; }
figure.code figcaption { font: 600 7.4pt 'Liberation Mono', monospace; background: #1d4ed8; color: #fff; padding: 2pt 7pt; border-radius: 3pt 3pt 0 0; display: inline-block; }
figure.code .hl pre { margin-top: 0; border-radius: 0 3pt 3pt 3pt; }
figure.shot { text-align: center; page-break-inside: avoid; }
figure.shot img { max-width: 100%; max-height: 95mm; border: .6pt solid #cbd5e1; border-radius: 3pt; }
figure.shot.tall img { max-height: 150mm; }
figure.shot figcaption { font-size: 7.8pt; color: #4b5563; font-style: italic; margin-top: 3pt; }
table { border-collapse: collapse; width: 100%; margin: 6pt 0 10pt; font-size: 8.6pt; page-break-inside: avoid; }
th, td { border: .6pt solid #cbd5e1; padding: 3pt 5pt; text-align: left; vertical-align: top; }
th { background: #eff6ff; }
blockquote.callout { margin: 7pt 0; padding: 5pt 9pt; border-left: 3.5pt solid; border-radius: 0 3pt 3pt 0; page-break-inside: avoid; }
blockquote.callout p { margin: 0; }
.try { background: #ecfdf5; border-color: #059669; } .tip { background: #eff6ff; border-color: #1d4ed8; }
.warn { background: #fef2f2; border-color: #dc2626; } .ver { background: #fffbeb; border-color: #d97706; }
hr { border: 0; border-top: .6pt solid #e5e7eb; margin: 10pt 0; }
ul, ol { padding-left: 16pt; }
.hl .c, .hl .c1, .hl .cm { color: #6b7280; font-style: italic; }
.cover { page-break-after: always; height: 210mm; background: #0f172a; color: #fff; display: flex; align-items: center; }
.cover-inner { padding: 0 16mm; width: 100%; }
.series { font-size: 7.5pt; letter-spacing: 2pt; color: #93c5fd; margin-bottom: 24mm; }
.cover-title { font-size: 40pt; line-height: 1; border: 0; color: #fff; page-break-before: avoid; margin: 0; letter-spacing: 2pt; }
.cover-sub { font-size: 20pt; color: #93c5fd; margin: 6mm 0; }
.cover-tag { font-size: 11pt; color: #e5e7eb; }
.badge { display: inline-block; margin-top: 8mm; padding: 3pt 10pt; border: 1.5pt solid #f59e0b; color: #f59e0b; font-weight: 700; letter-spacing: 1pt; font-size: 9pt; }
.cover-author { margin-top: 30mm; font-size: 11pt; letter-spacing: 3pt; }
.front { page: front; page-break-after: always; font-size: 8.8pt; }
.front-title { color: #0f172a; font-size: 16pt; margin-top: 0; }
.small { font-size: 7.6pt; color: #4b5563; }
.toc li { margin: 2pt 0; }
.author-img { width: 46mm; height: 46mm; border-radius: 0; object-fit: cover; display: block; margin: 8pt 0 12pt; border: 1.5pt solid #1d4ed8; }
.about-page h1 { page-break-before: avoid; margin-top: 0; }
"""
doc = f"<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><title>Lucid MySQL</title><style>{css}{fmt.get_style_defs('.hl')}</style></head><body>{cover}{body}</body></html>"
(BUILD / "book.html").write_text(doc, encoding="utf-8")
out = ROOT / "Lucid MySQL Revised Edition.pdf"
with sync_playwright() as p:
    b = p.chromium.launch(executable_path="/usr/bin/google-chrome", args=["--no-sandbox"])
    pg = b.new_page()
    pg.goto((BUILD / "book.html").as_uri())
    pg.wait_for_load_state("networkidle")
    pg.pdf(path=str(out), prefer_css_page_size=True, print_background=True)
    b.close()
print("built", out)
