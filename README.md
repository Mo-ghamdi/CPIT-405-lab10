# CPIT-405 Lab 10 — PHP and MariaDB

**Student:** Mohamad Alghamdi  
**Student ID:** 2338595

This folder covers the three items in the Lab 10 assessment:

1. `power.php` — an iterative `power($base, $exponent)` function, with a form to demonstrate positive, zero, and negative integer exponents.
2. `oop_demo.php` — PHP classes that translate the supplied UML diagram: `Professor` inherits from `Person`, with its own salary and `teach()` method.
3. `database.php` — a PDO connection to MariaDB that executes `SHOW DATABASES;` and displays the returned names.

Every PHP file starts with the required student ID and name comment.

## Run locally

1. Install or open a PHP environment with MariaDB, such as XAMPP.
2. Start Apache and MySQL/MariaDB.
3. Put this folder under the web server's document root (for XAMPP, `htdocs`).
4. Visit `http://localhost/CPIT-405-lab10/`.

The database example uses PDO's MySQL driver. Its defaults are `127.0.0.1:3306`, user `root`, and an empty password (the common XAMPP setup). For a different setup, configure `DB_HOST`, `DB_PORT`, `DB_USER`, and `DB_PASSWORD` in the web server's environment before starting Apache. The page does not print connection credentials or raw database exceptions.

