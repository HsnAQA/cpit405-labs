<?php
// CPIT-405 Lab 10
// Name: Hassan Asiri
// Student ID: 2339657
// Task 3: connect to MariaDB and list all the databases.

require "db.php";

$databases = array();
$error = "";
try {
    $conn = db_connection($host, $port, $username, $password);
    $databases = list_databases($conn);
} catch (PDOException $e) {
    $error = "Connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 10: databases</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Task 3: SHOW DATABASES</h1>
        <?php if ($error != "") { ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <p>Check the settings in db.php.</p>
        <?php } else { ?>
            <p>Connected successfully. The server has <?php echo count($databases); ?> databases:</p>
            <table>
                <tr><th>#</th><th>Database</th></tr>
                <?php foreach ($databases as $i => $name) { ?>
                    <tr><td><?php echo $i + 1; ?></td><td><?php echo htmlspecialchars($name); ?></td></tr>
                <?php } ?>
            </table>
        <?php } ?>
        <p class="back"><a href="index.php">Back to Lab 10</a></p>
    </main>
</body>
</html>
