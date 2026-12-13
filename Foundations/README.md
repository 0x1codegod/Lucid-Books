# Lucid Foundations: HTML & CSS (Revised Edition)

Companion code for the book. Every listing in the book is pulled from these files.

## Run it
Open any `.html` file in your browser. Start with `ch02/01-skeleton.html`, and finish with `project/index.html`.

## Folders
| Folder | Contents |
|---|---|
| `ch02` - `ch05` | Examples for each chapter |
| `project/` | The Contact Us project (Chapter 6) |
| `solutions/` | Solutions to the **Apply** exercises |
| `exercises/bug-hunt/` | `broken.html` (find the bug) and `fixed.html` |
| `tests/check.py` | Static checks: doctype, lang, charset, viewport, title, one h1, alt text, unique ids, labelled fields, local links |
| `tools/` | `shots.py` (browser checks and screenshots), `build.py` (builds the PDF) |

## Tested with
Google Chrome for Testing 158 (automated), phone width 390px and desktop width 1280px, 6 Dec 2026.
Not yet checked in Firefox or Safari, or with the W3C validator.

```
python3 tests/check.py     # static checks (needs: beautifulsoup4)
python3 tools/shots.py     # browser checks (needs: playwright + a Chrome/Chromium)
```

## Licence
Code: MIT License (see the LICENSE file at the top of the repo). The book text is all rights reserved.

## Errata
[Add your errata page URL.] Open an issue with the chapter, page and what you expected.
