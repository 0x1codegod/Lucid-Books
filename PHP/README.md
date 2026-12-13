# Lucid PHP, Revised Edition: companion code

Every example in the book is a file here. Every **Output** box in the book is the recorded output of that file.

- `examples/chNN/` runs from the command line (`php examples/ch02/01-variables.php`).
- `examples/web/` holds web examples. Each has a `NAME.http` file listing the requests the tests send to PHP's built-in server.
- `examples/web/project/` is the Chapter 13 project.
- `solutions/` answers the "Apply" exercises.
- `data/lucid_shop.sqlite.sql` is a SQLite copy of the `lucid_shop` database from *Lucid MySQL*, used by the tests.

## Run an example

```
php examples/ch04/01-indexed.php
cd examples && php -S localhost:8000      # then open http://localhost:8000/web/project/index.php
```

## Database settings

The database examples read environment variables (no password lives in the code):

```
LUCID_DSN="mysql:host=127.0.0.1;dbname=lucid_shop;charset=utf8mb4"
LUCID_USER=shop_app
LUCID_PASS=your-password-here
```

Load the database first: `mysql -u root -p < ../MySQL/sql/lucid_shop.sql`

## Tests

```
python3 tests/run_examples.py                 # runs everything on PHP + SQLite and compares with the .out files
python3 tests/run_examples.py --update        # re-record the .out files after you change an example
python3 tests/run_examples.py --mysql "mysql:host=127.0.0.1;port=3307;dbname=lucid_shop;charset=utf8mb4" root lucid
```

The last form is meant to run the database examples on a real MySQL server and write `tests/mysql-verified.txt` when they all pass. **It has not been run yet** (the author's test machine had no MySQL), so expect to fix small things the first time. Any warning or notice from PHP counts as a failure.

Outputs in the repo were recorded on SQLite; money is printed with `number_format()` so both databases print the same.

## Build the PDF

`python3 tools/build.py` (needs Python with `markdown`, `beautifulsoup4`, `pygments`, `playwright`, and Chrome).

License of the code: MIT License (see the LICENSE file at the top of the repo). The book text is not licensed for reuse.
