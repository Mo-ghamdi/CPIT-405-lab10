<?php
// Student ID: 2338595 | Name: Mohamad Alghamdi
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CPIT-405 Lab 10</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: #172033; background: #f4f7fb; }
        body { margin: 0; }
        main { width: min(900px, calc(100% - 32px)); margin: 52px auto; }
        .eyebrow { color: #53627b; font-size: .82rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }
        h1 { margin: 8px 0; font-size: clamp(2rem, 5vw, 3rem); }
        .intro { color: #53627b; margin: 0 0 28px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        a.card { display: block; padding: 22px; border: 1px solid #dbe3ef; border-radius: 16px; background: white; color: inherit; text-decoration: none; box-shadow: 0 8px 24px #243b5310; }
        a.card:hover { border-color: #7398d4; transform: translateY(-2px); }
        h2 { margin: 0 0 8px; font-size: 1.1rem; }
        p { margin: 0; color: #53627b; line-height: 1.55; }
        footer { margin-top: 28px; color: #68778f; font-size: .9rem; }
    </style>
</head>
<body>
<main>
    <p class="eyebrow">CPIT-405 · PHP and MariaDB</p>
    <h1>Lab 10</h1>
    <p class="intro">Three examples covering the lab assessment requirements.</p>
    <section class="grid" aria-label="Lab examples">
        <a class="card" href="power.php">
            <h2>1. Power function</h2>
            <p>Calculate a base raised to an integer exponent with an iterative function.</p>
        </a>
        <a class="card" href="oop_demo.php">
            <h2>2. Person and Professor</h2>
            <p>Translate the provided class diagram into PHP classes and demonstrate inheritance.</p>
        </a>
        <a class="card" href="database.php">
            <h2>3. MariaDB connection</h2>
            <p>Connect with PDO and display the database names returned by <code>SHOW DATABASES;</code>.</p>
        </a>
    </section>
    <footer>Student ID: 2338595 · Mohamad Alghamdi</footer>
</main>
</body>
</html>
