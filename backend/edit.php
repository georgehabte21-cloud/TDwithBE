<?php 

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");
 if($_SERVER['REQUEST_METHOD']=='OPTIONS'){
    http_response_code(200);
    exit();
 }
 include "db.php";
 $data=json_decode(file_get_contents("php://input"),true);
 $id=$data["id"]??"";
 $task=$data["task"]?? "";
 $sql="UPDATE tasks SET task='$task' WHERE id=$id";
 if($conn->query($sql)){
    echo json_encode([
        "message"=>"task Update"
    ]);

 }
 else{
    echo json_encode([
        "message"=>"Update Failed"
    ]);
 }
?>