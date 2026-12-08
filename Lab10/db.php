<?php
// CPIT-405 Lab 10
// Name: Hassan Asiri
// Student ID: 2339657
// Database settings in one place. Change these to your own MariaDB settings.

$host = "localhost";
$port = 3306;
$username = "root";
$password = "your_password";

function db_connection($host, $port, $username, $password)
{
    $dsn = "mysql:host=$host;port=$port";
    // Create a PDO connection object and connect to the server
    $conn = new PDO($dsn, $username, $password);
    // throw exceptions whenever a database error occurs
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function list_databases($conn)
{
    $stmt = $conn->prepare("SHOW DATABASES;");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
