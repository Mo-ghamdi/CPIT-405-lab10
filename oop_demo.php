<?php
// Student ID: 2338595 | Name: Mohamad Alghamdi

/** Represents the Person class in the supplied diagram. */
class Person
{
    private $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function speak()
    {
        return 'Hello, my name is ' . $this->name . '.';
    }

    public function getName()
    {
        return $this->name;
    }
}

/** Professor inherits Person and adds the salary field and teach() operation. */
class Professor extends Person
{
    private $salary;

    public function __construct($name, $salary)
    {
        parent::__construct($name);
        $this->salary = (float) $salary;
    }

    public function getSalary()
    {
        return $this->salary;
    }

    public function teach()
    {
        return 'Professor ' . $this->getName() . ' is teaching.';
    }
}

$person = new Person('Sara');
$professor = new Professor('Dr. Ali', 18500.50);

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
    <title>Person and Professor · Lab 10</title>
    <style>
        body { margin: 0; padding: 32px 16px; background: #f4f7fb; color: #172033; font-family: system-ui, sans-serif; }
        main { max-width: 700px; margin: 24px auto; }
        a { color: #285db5; text-decoration: none; }
        h1 { margin: 22px 0 8px; }
        p { color: #53627b; line-height: 1.55; }
        .diagram, .card { padding: 22px; background: white; border: 1px solid #dbe3ef; border-radius: 14px; }
        .diagram { display: grid; grid-template-columns: 1fr auto 1fr; gap: 18px; align-items: center; margin: 20px 0; }
        .class-name { font-weight: 750; font-size: 1.12rem; padding-bottom: 10px; border-bottom: 1px solid #dbe3ef; }
        .diagram ul { padding-left: 20px; margin-bottom: 0; color: #53627b; }
        .arrow { font-size: 1.7rem; color: #285db5; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 14px; }
        .card h2 { margin: 0 0 12px; font-size: 1.05rem; }
        .card p { margin: 7px 0; }
        @media (max-width: 560px) { .diagram { grid-template-columns: 1fr; } .arrow { transform: rotate(-90deg); text-align: center; } }
    </style>
</head>
<body>
<main>
    <a href="index.php">← Lab 10</a>
    <h1>Person and Professor</h1>
    <p>The PHP class relationship below follows the provided UML: <code>Professor</code> extends <code>Person</code>.</p>
    <section class="diagram" aria-label="Person and Professor class diagram">
        <div><div class="class-name">Person</div><ul><li>name: String</li><li>speak()</li><li>getName(): String</li></ul></div>
        <div class="arrow" aria-label="inherits from">←</div>
        <div><div class="class-name">Professor extends Person</div><ul><li>salary: Float</li><li>teach()</li></ul></div>
    </section>
    <section class="cards" aria-label="PHP object demonstrations">
        <article class="card">
            <h2>Person object</h2>
            <p><strong>Name:</strong> <?= escape($person->getName()) ?></p>
            <p><strong>speak():</strong> <?= escape($person->speak()) ?></p>
        </article>
        <article class="card">
            <h2>Professor object</h2>
            <p><strong>Inherited name:</strong> <?= escape($professor->getName()) ?></p>
            <p><strong>Salary:</strong> <?= escape(number_format($professor->getSalary(), 2)) ?></p>
            <p><strong>Inherited speak():</strong> <?= escape($professor->speak()) ?></p>
            <p><strong>teach():</strong> <?= escape($professor->teach()) ?></p>
        </article>
    </section>
</main>
</body>
</html>
