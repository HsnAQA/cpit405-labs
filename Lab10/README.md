# Lab 10: PHP and MariaDB

| Task | File | What it does |
| --- | --- | --- |
| 1. Power function | `power.php` | `power($a, $b)` with a `for` loop, and `power_recursive($a, $b)`. A small GET form tries any numbers. |
| 2. Diagram to code | `Person.php`, `Professor.php`, `classes.php` | `Professor extends Person`. Private `name` and `salary`, public `speak()`, `getName()` and `Teach()`. |
| 3. List databases | `db.php`, `databases.php` | Connects with PDO (exceptions on) and runs `SHOW DATABASES;`. |

The connection settings and the database functions live in `db.php` and are loaded with `require`.

## How to run

PHP pages do not run on GitHub Pages, so run them locally.

1. Install PHP and MariaDB (for example XAMPP).
2. Open `db.php` and set your MariaDB `username` and `password` (the file has placeholders).
3. In this folder run: `php -S localhost:4000`
4. Open http://localhost:4000/index.php
