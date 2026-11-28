<?php
// Student ID: 2338595 | Name: Mohamad Alghamdi

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD');
$password = $password === false ? '' : $password;

$databases = [];
$error = null;

try {
    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // The lab asks to retrieve all database names using this query.
    $statement = $pdo->query('SHOW DATABASES;');
    $databases = $statement->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $exception) {
    $error = 'Could not connect to MariaDB. Check that the server is running, the PDO MySQL extension is enabled, and DB_HOST, DB_PORT, DB_USER, and DB_PASSWORD are correct.';
}

function escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MariaDB connection · Lab 10</title>
    <style>
        body { margin: 0; padding: 32px 16px; background: #f4f7fb; color: #172033; font-family: system-ui, sans-serif; }
        main { max-width: 680px; margin: 24px auto; padding: 28px; background: white; border: 1px solid #dbe3ef; border-radius: 16px; }
        a { color: #285db5; text-decoration: none; }
        h1 { margin: 22px 0 8px; }
        p { color: #53627b; line-height: 1.55; }
        code { background: #f0f3f8; padding: 2px 5px; border-radius: 4px; }
        .error { margin-top: 20px; padding: 14px; background: #fff1f0; border-radius: 9px; color: #9f2d26; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 11px 12px; border-bottom: 1px solid #e5eaf1; text-align: left; }
        th { color: #53627b; font-size: .88rem; }
    </style>
</head>
<body>
<main>
    <a href="index.php">← Lab 10</a>
    <h1>MariaDB connection</h1>
    <p>This page connects to MariaDB with PDO and executes <code>SHOW DATABASES;</code>.</p>
    <?php if ($error !== null): ?>
        <div class="error" role="alert"><?= escape($error) ?></div>
        <p>For XAMPP, start Apache and MySQL in the control panel. The defaults are host <code>127.0.0.1</code>, port <code>3306</code>, user <code>root</code>, and an empty password. Set the <code>DB_*</code> environment variables if your local setup differs.</p>
    <?php else: ?>
        <p role="status">Connected successfully. Found <?= count($databases) ?> database(s).</p>
        <table>
            <thead><tr><th scope="col">#</th><th scope="col">Database name</th></tr></thead>
            <tbody>
            <?php foreach ($databases as $index => $database): ?>
                <tr><td><?= $index + 1 ?></td><td><?= escape($database) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
