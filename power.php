<?php
// Student ID: 2338595 | Name: Mohamad Alghamdi

/**
 * Return a base raised to an integer exponent using repeated multiplication.
 * Negative exponents return the reciprocal. 0 raised to a negative exponent is undefined.
 */
function power($base, $exponent)
{
    if (!is_numeric($base) || !is_numeric($exponent) || (float) $exponent !== (float) (int) $exponent) {
        throw new InvalidArgumentException('Enter a numeric base and an integer exponent.');
    }

    $base = $base + 0;
    $exponent = (int) $exponent;

    if ($base == 0 && $exponent < 0) {
        throw new DomainException('Zero cannot be raised to a negative exponent.');
    }

    $result = 1;
    for ($i = 0, $count = abs($exponent); $i < $count; $i++) {
        $result *= $base;
    }

    return $exponent < 0 ? 1 / $result : $result;
}

$answer = null;
$error = null;
$baseInput = $_POST['base'] ?? '2';
$exponentInput = $_POST['exponent'] ?? '5';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $answer = power($baseInput, $exponentInput);
    } catch (InvalidArgumentException | DomainException $exception) {
        $error = $exception->getMessage();
    }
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
    <title>Power Function · Lab 10</title>
    <style>
        body { margin: 0; padding: 32px 16px; background: #f4f7fb; color: #172033; font-family: system-ui, sans-serif; }
        main { max-width: 560px; margin: 24px auto; padding: 28px; background: white; border: 1px solid #dbe3ef; border-radius: 16px; }
        a { color: #285db5; text-decoration: none; }
        h1 { margin: 22px 0 8px; }
        p { color: #53627b; line-height: 1.55; }
        label { display: block; margin: 18px 0 6px; font-weight: 650; }
        input { box-sizing: border-box; width: 100%; padding: 11px 12px; border: 1px solid #c8d2e1; border-radius: 9px; font: inherit; }
        button { margin-top: 20px; padding: 11px 16px; border: 0; border-radius: 9px; background: #234f9b; color: white; font: inherit; cursor: pointer; }
        .result, .error { margin-top: 20px; padding: 14px; border-radius: 9px; }
        .result { background: #eef7f0; color: #205b32; }
        .error { background: #fff1f0; color: #9f2d26; }
    </style>
</head>
<body>
<main>
    <a href="index.php">← Lab 10</a>
    <h1>Power function</h1>
    <p>The iterative <code>power($base, $exponent)</code> function multiplies the base by itself for the absolute value of the exponent. It also supports negative integer exponents.</p>
    <form method="post">
        <label for="base">Base</label>
        <input id="base" name="base" type="number" step="any" value="<?= escape($baseInput) ?>" required>
        <label for="exponent">Integer exponent</label>
        <input id="exponent" name="exponent" type="number" step="1" value="<?= escape($exponentInput) ?>" required>
        <button type="submit">Calculate</button>
    </form>
    <?php if ($answer !== null): ?>
        <div class="result" role="status"><strong>Result:</strong> <?= escape($baseInput) ?><sup><?= escape($exponentInput) ?></sup> = <?= escape($answer) ?></div>
    <?php elseif ($error !== null): ?>
        <div class="error" role="alert"><?= escape($error) ?></div>
    <?php endif; ?>
</main>
</body>
</html>
