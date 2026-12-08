<?php
// CPIT-405 Lab 12
// Name: Hassan Asiri
// Student ID: 2339657
// Generates the same table as JSON or XML. Use students.php?format=json or students.php?format=xml

$students = array(
    array("name" => "Mohammad", "total" => 4),
    array("name" => "Fahad", "total" => 3.5)
);

$format = isset($_GET["format"]) ? $_GET["format"] : "json";

if ($format == "xml") {
    // Build the XML document with SimpleXML
    $xml = new SimpleXMLElement("<students/>");
    foreach ($students as $student) {
        $item = $xml->addChild("student");
        $item->addChild("name", htmlspecialchars($student["name"]));
        $item->addChild("total", $student["total"]);
    }
    header("Content-Type: application/xml");
    echo $xml->asXML();
} else {
    header("Content-Type: application/json");
    echo json_encode($students);
}
