<?php

header("Content-Type: application/json");
require '../config.php';
include '../functions.php';


$data_json = file_get_contents("php://input");
$data = json_decode($data_json, true);

if (!is_array($data)) {
     http_response_code(400);
     echo json_encode(["ok" => false, "message" => "Invalid JSON body"]);
     exit;
}

$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';



$stmt = $conn->prepare("select * from persons where phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {

     $data = [
          "message" => "person already exist",
          "status" => "exist",
          "info" => $result->fetch_assoc()

     ];

} else {
     $data = [
          "message" => "person not exist",
          "status" => "not_exist"

     ];
}

echo json_encode($data);
exit;




























?>