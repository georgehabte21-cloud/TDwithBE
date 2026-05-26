<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "db.php";

$id = $_GET["id"];

$conn->query("DELETE FROM tasks WHERE id=$id");

echo json_encode([
    "message" => "Task Deleted"
]);

?>