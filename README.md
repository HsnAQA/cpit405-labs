# CPIT-405 Labs

All my lab work for CPIT-405 Internet Applications (King Abdulaziz University), one folder per lab.

Live site (GitHub Pages): https://hsnaqa.github.io/cpit405-labs/

## Labs

| Lab | Topic | Folder | Live page |
| --- | --- | --- | --- |
| Lab 1 | Development environment and web basics | [`Lab1/`](Lab1/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab1/) |
| Lab 2 | HTML structure | [`Lab2/`](Lab2/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab2/) |
| Lab 3 | CSS selectors and priority | [`Lab3/`](Lab3/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab3/) |
| Lab 4 | Auto parts order form (HTML and CSS) | [`Lab4/`](Lab4/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab4/) |
| Lab 5 | NBA player stats dashboard (DOM API and JS events) | [`Lab5/`](Lab5/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab5/) |
| Lab 6 | Like and dislike with cookies (JavaScript) | [`Lab6/`](Lab6/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab6/) |
| Lab 7 | Image search with the Unsplash API (XHR, fetch, async/await) | [`Lab7/`](Lab7/) | [Open](https://hsnaqa.github.io/cpit405-labs/Lab7/) |
| Lab 10 | PHP and MariaDB (power function, classes, SHOW DATABASES) | [`Lab10/`](Lab10/) | Runs locally |
| Lab 11 | Ajax with PHP and JSON | [`Lab11/`](Lab11/) | Runs locally |
| Lab 12 | Ajax with XML, JSON and POST | [`Lab12/`](Lab12/) | Runs locally |

## Repository layout

| Location | Purpose |
| --- | --- |
| `index.html` | Course homepage that links to every lab. |
| `LabN/` | Everything for lab N. Each lab opens from its own `index.html` (or `index.php`). |
| `assets/lab.css` | The shared look (font, colors, tables, forms) every lab page loads before its own CSS. |

Lab tasks are listed on the course site: https://cpit405.gitlab.io/labs/

## Running the PHP labs (10, 11, 12)

GitHub Pages only serves static files, so the PHP labs run on your own machine:

1. Install PHP and MariaDB (for example XAMPP).
2. For Lab 10, set your MariaDB username and password in `Lab10/db.php`.
3. In the lab folder run `php -S localhost:4000` and open http://localhost:4000/
