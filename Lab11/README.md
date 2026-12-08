# Lab 11: Ajax with PHP and JSON

1. `data.php` stores the table as a PHP array with keys (`name`, `total`).
2. `data.php` turns it into JSON with `json_encode` and sends it.
3. `script.js` requests `data.php` with Ajax (`XMLHttpRequest`), prints the result with `console.log`, and also builds the table with the DOM API.

| Name | Total |
| --- | --- |
| Mohammad | 4 |
| Fahad | 3.5 |

## How to run

PHP does not run on GitHub Pages. In this folder run `php -S localhost:4000`, open http://localhost:4000/index.html, press the button and open the console (F12).
