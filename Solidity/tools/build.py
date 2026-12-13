#!/usr/bin/env python3
"""Build the Lucid Solidity PDF from book/book.md.  Code and outputs come from the repo files,
so the book cannot drift from the tested examples.  Run: python3 tools/build.py"""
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
LEX = {".sol": "solidity", ".mjs": "javascript", ".js": "javascript", ".steps": "text", ".json": "json"}

def put(markup):
    key = f"@@@T{len(tokens)}@@@"; tokens[key] = markup; return key

def code_fig(rel):
    f = ROOT / rel
    return f'<figure class="code"><figcaption>{html.escape(rel)}</figcaption>{highlight(f.read_text(encoding="utf-8").strip(), get_lexer_by_name(LEX[f.suffix]), fmt)}</figure>'

def out_path(rel):
    p = ROOT / rel
    if rel.endswith(".test.mjs"): return p.with_name(p.name[:-9] + ".test.out")
    return p.with_suffix(".out")

def out_fig(rel, label="Output"):
    o = out_path(rel)
    if not o.exists(): return ""
    return f'<figure class="out"><figcaption>{label}</figcaption><pre>{html.escape(o.read_text().rstrip())}</pre></figure>'

md = (ROOT / "book" / "book.md").read_text(encoding="utf-8")
md = re.sub(r"^@@sol (\S+)$", lambda m: put(code_fig(m.group(1))), md, flags=re.M)
md = re.sub(r"^@@run (\S+)$", lambda m: put(out_fig(m.group(1), "Transcript: " + html.escape(Path(m.group(1)).name))), md, flags=re.M)
md = re.sub(r"^@@test (\S+)$", lambda m: put('<div class="pair">' + code_fig(m.group(1)) + out_fig(m.group(1), "Test results") + "</div>"), md, flags=re.M)
md = re.sub(r"^@@diag (\S+)$", lambda m: put('<div class="pair">' + code_fig(m.group(1)) + out_fig(m.group(1), "What the compiler says") + "</div>"), md, flags=re.M)

def shot(m):
    f = BUILD / "img" / f"{m.group(1)}.png"
    if not f.exists(): raise SystemExit(f"missing screenshot {f}")
    return put(f'<figure class="shot"><img src="{f.as_uri()}" alt="{html.escape(m.group(2))}"><figcaption>{html.escape(m.group(2))}</figcaption></figure>')
md = re.sub(r'^@@shot (\S+) "(.*)"$', shot, md, flags=re.M)

TW = ROOT / "tests" / "tested-with.txt"
if TW.exists():
    solcv, evm, n, day = TW.read_text().split("\n")[:4]
    solcv = solcv.split("+")[0]
    md = md.replace("@@solcversion", solcv)
    status = f"**Tested with:** the Solidity compiler (`solc`, JavaScript build) **{solcv}**, target EVM **{evm}**, run in an in-process Ethereum virtual machine (EthereumJS), using the repo's `tests/run_examples.mjs` on {day}. All {n} examples compiled with **no warnings** (apart from the ones Appendix D shows on purpose) and printed exactly the output shown."
else:
    md = md.replace("@@solcversion", "[solc version]")
    status = "**Tested with:** [solc version, date]."
md = md.replace("@@status", status)

body = markdown.markdown(md, extensions=["tables", "fenced_code", "sane_lists"])
for k, v in tokens.items():
    body = body.replace(f"<p>{k}</p>", v)
assert "@@" not in body, "unresolved directive: " + re.search(r"@@.{0,40}", body).group(0)
soup = BeautifulSoup(body, "html.parser")
for bq in soup.find_all("blockquote"):
    s = bq.find("strong")
    label = s.get_text().strip().rstrip(":").lower() if s else ""
    bq["class"] = ["callout", {"try it": "try", "tip": "tip", "warning": "warn", "version note": "ver"}.get(label, "tip")]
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
  <h1 class="cover-title">LUCID<br>SOLIDITY</h1>
  <div class="cover-sub">From first contract to a tested crowdfunding app</div>
  <p class="cover-tag">Write smart contracts that are clear, tested and safe, one runnable example at a time.</p>
  <div class="badge">Revised Edition</div>
  <div class="cover-author">SHEDRACK OKPAKO</div>
</div></section>
<section class="front">
  <h2 class="front-title">Lucid Solidity</h2>
  <p><strong>Revised Edition</strong>, 2026<br>(first published 2022 as <em>Lucid SOLIDITY: Smart contracts are actually really smart, you think you can write one?</em>)</p>
  <p>Shedrack Okpako<br>Lucidity Press</p>
  <p>&copy; 2022, 2026 Shedrack Okpako. All rights reserved. No part of this book may be reproduced without permission from the author, except for brief quotations in reviews.</p>
  <p>The code examples in the companion repository are released under the MIT License (see the LICENSE file in the repo). The book text is not.</p>
  <p>Contact: codingshedrack@gmail.com</p>
  <p>Companion code, errata and updates: https://github.com/0x1codegod/Lucid-Books/tree/main/Solidity</p>
  <p class="small">All names and data in the examples are fictional.</p>
  <h3>Contents</h3>
  <ol class="toc">
    <li>Your first smart contract</li><li>Value types</li><li>Reference types</li><li>Functions</li>
    <li>State and the blockchain's globals</li><li>Errors</li><li>Events</li><li>Modifiers and access control</li>
    <li>Inheritance, interfaces and libraries</li><li>Sending and receiving ether</li><li>Testing contracts</li><li>Security</li>
    <li>Tokens</li><li>Project: a crowdfunding contract</li>
  </ol>
  <p class="small">Appendices: quick reference, answers, tested-with and errata, reading old Solidity, where next.</p>
</section>
"""
_head, _tail = cover.split('<section class="front">', 1)
cover = _head + '<section class="front about-page">' + about + '</section>\n<section class="front">' + _tail
css = (ROOT.parent / "MySQL" / "tools" / "build.py").read_text()
css = css[css.index('css = """') + 9: css.index('"""\ndoc =')]
css += 'h2, h3 { break-after: avoid; page-break-after: avoid; } figure.code { break-inside: avoid; } '
css += 'pre { page-break-inside: auto; break-inside: auto; } figure.code { break-inside: auto; page-break-inside: auto; } figure.code figcaption { break-after: avoid; } pre { orphans: 4; widows: 4; } '
css += '.toc { columns: 2; column-gap: 12mm; font-size: 8.4pt; } .toc li { break-inside: avoid; }'
doc = f"<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><title>Lucid Solidity</title><style>{css}{fmt.get_style_defs('.hl')}</style></head><body>{cover}{body}</body></html>"
(BUILD / "book.html").write_text(doc, encoding="utf-8")
out = ROOT / "Lucid Solidity Revised Edition.pdf"
with sync_playwright() as p:
    b = p.chromium.launch(executable_path="/usr/bin/google-chrome", args=["--no-sandbox"])
    pg = b.new_page(); pg.goto((BUILD / "book.html").as_uri()); pg.wait_for_load_state("networkidle")
    pg.pdf(path=str(out), prefer_css_page_size=True, print_background=True); b.close()
print("built", out)
