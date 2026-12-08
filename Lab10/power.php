<?php
// CPIT-405 Lab 10
// Name: Hassan Asiri
// Student ID: 2339657
// Task 1: a power function that takes a and b and returns a to the power b.

// Iterative version: multiply a by itself b times
function power($a, $b)
{
    $result = 1;
    for ($i = 0; $i < $b; $i++) {
        $result = $result * $a;
    }
    return $result;
}

// Recursive version: a^b = a * a^(b-1), and a^0 = 1
function power_recursive($a, $b)
{
    if ($b == 0) {
        return 1;
    }
    return $a * power_recursive($a, $b - 1);
}

// Read the numbers from the form (GET), with default values
$a = isset($_GET["a"]) ? (int) $_GET["a"] : 2;
$b = isset($_GET["b"]) ? (int) $_GET["b"] : 10;
$error = "";
if ($b < 0) {
    $error = "b must be 0 or more.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 10: power function</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/lab.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="lab-bar"><a href="../">CPIT-405 Labs</a><strong class="lab-no">LAB <b>10</b> &middot; PHP and MariaDB</strong></header>
    <main>
        <h1>Task 1: power(a, b)</h1>
        <form method="get" action="power.php">
            <label for="a">a</label>
            <input type="number" id="a" name="a" value="<?php echo htmlspecialchars($a); ?>" required>
            <label for="b">b</label>
            <input type="number" id="b" name="b" min="0" value="<?php echo htmlspecialchars($b); ?>" required>
            <input type="submit" value="Calculate">
        </form>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } else { ?>
            <p>Iterative: power(<?php echo $a; ?>, <?php echo $b; ?>) = <strong><?php echo power($a, $b); ?></strong></p>
            <p>Recursive: power_recursive(<?php echo $a; ?>, <?php echo $b; ?>) = <strong><?php echo power_recursive($a, $b); ?></strong></p>
        <?php } ?>

        <h3>More examples</h3>
        <ul>
            <?php
            $examples = array(array(3, 4), array(5, 0), array(10, 3));
            foreach ($examples as $pair) {
                echo "<li>power(" . $pair[0] . ", " . $pair[1] . ") = " . power($pair[0], $pair[1]) . "</li>";
            }
            ?>
        </ul>
        <p class="back"><a href="index.php">Back to Lab 10</a></p>
    </main>
</body>
</html>
