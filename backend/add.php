<?php

header("Access-Control-Allow-Origin: *"); //Allow any frontend (Vue, React, etc.) to access this API
header("Access-Control-Allow-Headers: Content-Type"); //Allow frontend to send JSON data
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");//Response will be JSON format

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "db.php";

$data = json_decode( 
    file_get_contents("php://input"),
    true
);          //Get JSON data from frontend and convert it to PHP array”

$task = $data["task"] ?? "";

$sql = "INSERT INTO tasks(task)
VALUES('$task')";
//Convert PHP array → JSON (for frontend)
if ($conn->query($sql)) {
    echo json_encode([
        "message" => "Task Added"
    ]);
} else {
    echo json_encode([
        "message" => "Failed"
    ]);
}

?>
