#!/usr/bin/env python3
"""Builds sql/lucid_shop.sql (create database + schema + data) for phpMyAdmin/Workbench imports."""
from pathlib import Path
R = Path(__file__).resolve().parent.parent / "sql"
head = "-- Lucid MySQL: one-file setup. Re-running it resets the sample database.\nDROP DATABASE IF EXISTS lucid_shop;\nCREATE DATABASE lucid_shop CHARACTER SET utf8mb4;\nUSE lucid_shop;\n\n"
(R / "lucid_shop.sql").write_text(head + (R / "schema.mysql.sql").read_text() + "\n" + (R / "seed.sql").read_text())
print("wrote sql/lucid_shop.sql")
