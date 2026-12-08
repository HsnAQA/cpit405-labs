<?php
// CPIT-405 Lab 12
// Name: Hassan Asiri
// Student ID: 2339657
// Receives a POST request (name and total) and replies with JSON.

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    echo json_encode(array("ok" => false, "message" => "Use the POST method."));
    exit;
}

$name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$total = isset($_POST["total"]) ? $_POST["total"] : "";

if ($name == "" || !is_numeric($total)) {
    http_response_code(400);
    echo json_encode(array("ok" => false, "message" => "Send a name and a numeric total."));
    exit;
}

$total = (float) $total;
$result = $total >= 3 ? "Excellent" : "Keep going";

echo json_encode(array(
    "ok" => true,
    "message" => "Received " . $name . " with total " . $total . ".",
    "result" => $result
));
