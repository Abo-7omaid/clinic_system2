<?php

header("Content-Type: application/json");
require "../config.php";
include '../functions.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
     http_response_code(405);
     echo json_encode(["ok" => false, "message" => "Method not allowed"]);
     exit;
}


$data_json = file_get_contents("php://input");
$data = json_decode($data_json, true);

if (!is_array($data)) {
     http_response_code(400);
     echo json_encode(["ok" => false, "message" => "Invalid JSON body"]);
     exit;
}




$error = [];

$name = validate_input($data['name'] ?? '');
$dob = validate_input($data['dob'] ?? '');
$gender = validate_input(strtolower($data['gender'] ?? ''));

$phone = validate_input($data['phone'] ?? '');
$phone = validate_input($data['phone'] ?? '');
$address = validate_input($data['address'] ?? '');
$status = validate_input($data['status'] ?? 'active');
$patient_id = isset($data['patient_id']) && !empty($data['patient_id']) ? intval($data['patient_id']) : null;



if (empty($name) || empty($dob) || empty($gender) || empty($phone) || empty($address)) {
     $error[] = "Fields can not be empty! ";
}
if (!preg_match('/^7+[0-9]{8}$/', $phone)) {
     $error[] = "Phone must start with 7 and must be 9 digits! ";
}
if (!in_array($gender, ['male', 'female'], true)) {
     $error[] = "Invalid gender value.";
}

$dt = DateTime::createFromFormat('Y-m-d', $dob);
if (!$dt) {
     $error[] = "Invalid date of birth format.";
}

if ($error) {
     http_response_code(422);
     echo json_encode(["ok" => false, "error" => $error]);
     exit;
}

//if there is no error

$conn->begin_transaction();

// HANDLE UPDATE IF ID IS PRESENT
if ($patient_id) {
     try {
          //find person by phone-num
          $stmt = $conn->prepare("SELECT * FROM persons WHERE phone = ?  AND person_id != ?");
          $stmt->bind_param("si", $phone, $patient_id);
          $stmt->execute();
          $person_result = $stmt->get_result()->fetch_assoc();
          if ($person_result) {
               $error[] = "Phone number already exists.";
               echo json_encode([
                    "ok" => false,
                    "status" => "exists",
                    "message" => "Phone number already exists.",
                    "patient_name" => $person_result['name'],
                    "patient_phone" => $person_result['phone']
               ]);
               $conn->commit();
               exit;
          }
          // Update person details
          $stmt = $conn->prepare("UPDATE persons SET name = ?, phone = ? WHERE person_id = ?");
          $stmt->bind_param("ssi", $name, $phone, $patient_id);
          $stmt->execute();

          // Update patient details
          $stmt = $conn->prepare("UPDATE patients SET name = ?, dob = ?, gender = ?, address = ?, phone = ?, status = ? WHERE person_id = ?");
          $stmt->bind_param("ssssssi", $name, $dob, $gender, $address, $phone, $status, $patient_id);
          $stmt->execute();

          $conn->commit();

          echo json_encode([
               "ok" => true,
               "status" => "updated",
               "message" => "Patient record updated successfully.",
               "patient_id" => $patient_id
          ]);
          exit;

     } catch (Exception $e) {
          $conn->rollback();
          throw $e; // Re-throw to be caught by main catch block
     }
}

try {
     //find person by phone-num
     $stmt = $conn->prepare("SELECT * FROM persons WHERE phone = ? ");
     $stmt->bind_param("s", $phone);
     $stmt->execute();
     $person_result = $stmt->get_result()->fetch_assoc();

     // if($person_result['person_type'] == "guest"){

     // }



     if (!$person_result) {


          //if not found in person means that the patient is fully new
          //create new patient record


          $type = "patient";

          $stmt = $conn->prepare("INSERT INTO persons (name, phone, person_type) VALUES (?, ?, ?)");
          $stmt->bind_param("sss", $name, $phone, $type);
          $stmt->execute();
          $person_id = $conn->insert_id;
          $stmt = $conn->prepare("INSERT INTO patients (name, dob, gender, address, person_id) VALUES (?, ?, ?, ?, ?)");
          $stmt->bind_param("ssssi", $name, $dob, $gender, $address, $person_id);
          $stmt->execute();
          $patient_id = $conn->insert_id;
          echo json_encode([
               "ok" => true,
               "status" => "created",
               "message" => "Patient created successfully and connected to persons.",
               "patient_id" => $patient_id,
               "person_id" => $person_id
          ]);

          $conn->commit();
          exit;
     } else {
          //if found in person check if it is not patient means that the patient is already exists

          if ($person_result['person_type'] == "patient") {

               echo json_encode([
                    "ok" => true,
                    "status" => "exists",
                    "message" => "Patient already exists.",
                    "patient_name" => $person_result['name'],
                    "patient_phone" => $person_result['phone']
               ]);
               $conn->commit();
               exit;


          } else {


               $type = "patient";
               $person_id = $person_result['person_id'];
               $stmt = $conn->prepare("INSERT INTO patients (name, dob, gender, address, person_id) VALUES (?, ?, ?, ?, ?)");
               $stmt->bind_param("ssssi", $name, $dob, $gender, $address, $person_id);
               $stmt->execute();
               $patient_id = $conn->insert_id;
               $stmt = $conn->prepare("UPDATE persons SET name = ?, person_type = ? WHERE person_id = ?");
               $stmt->bind_param("ssi", $name, $type, $person_id);
               $stmt->execute();



               echo json_encode([
                    "ok" => true,
                    "status" => "created",
                    "message" => "Patient created successfully and connected to persons.",
                    "patient_id" => $patient_id,
                    "person_id" => $person_id
               ]);

               $conn->commit();
               exit;

          }







     }

} catch (Exception $e) {
     $conn->rollback();
     http_response_code(500);
     echo json_encode([
          "ok" => false,
          "message" => "Internal server error",
          "error" => $e->getMessage(),
          "name" => $name,
          "dob" => $dob,
          "gender" => $gender,
          "phone" => $phone,
          "address" => $address
     ]);

}



?>