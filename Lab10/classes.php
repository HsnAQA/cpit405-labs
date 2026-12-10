<?php
// CPIT-405 Lab 10
// Name: Hassan Asiri
// Student ID: 2339657
// Task 2 demo: create a Person and a Professor and call their methods.

require_once "Person.php";
require_once "Professor.php";

$student = new Person("Hassan");
$professor = new Professor("Dr. Badraddin", 25000.50);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 10: classes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/lab.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="lab-bar"><a href="../">CPIT-405 Labs</a><strong class="lab-no">LAB <b>10</b> &middot; PHP and MariaDB</strong></header>
    <main>
        <h1>Task 2: Person and Professor</h1>
        <img src="diagram.png" alt="Class diagram: Professor inherits from Person" class="diagram">

        <h3>Person</h3>
        <p><?php echo $student->speak(); ?></p>
        <p>getName(): <?php echo $student->getName(); ?></p>

        <h3>Professor (inherits from Person)</h3>
        <p><?php echo $professor->speak(); ?></p>
        <p><?php echo $professor->Teach(); ?></p>
        <p>Salary: <?php echo number_format($professor->getSalary(), 2); ?></p>
        <p>Is the professor a Person? <?php echo ($professor instanceof Person) ? "Yes" : "No"; ?></p>

        <p class="back"><a href="index.php">Back to Lab 10</a></p>
    </main>
</body>
</html>
