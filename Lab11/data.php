<?php
// CPIT-405 Lab 11
// Name: Hassan Asiri
// Student ID: 2339657
// Step 1: store the table as a PHP array with keys.
// Step 2: translate it to JSON with json_encode and send it as the response.

$students = array(
    array("name" => "Mohammad", "total" => 4),
    array("name" => "Fahad", "total" => 3.5)
);

header("Content-Type: application/json");
echo json_encode($students);
