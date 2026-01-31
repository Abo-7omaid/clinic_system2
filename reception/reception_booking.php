<?php
header("Content-Type: application/json");
require '../config.php';
include '../functions.php';

// 1. Get Input Data
$input = json_decode(file_get_contents("php://input"), true);


// Simple checks
if (empty($input['name']) || empty($input['phone']) || empty($input['date']) || empty($input['time']) || empty($input['service_id'])) {
     echo json_encode([
          "ok" => false,
          "message" => "Missing required fields",
          "name" => $input['name'],

          "phone" => $input['phone'],
          "date" => $input['date']


     ]);
     exit;
}

$name = validate_input($input['name']);
$phone = validate_input($input['phone']);
$doctor_id = validate_input($input['doctor_id']);
$date = validate_input($input['date']);
$time = validate_input($input['time']);
$service_id = validate_input($input['service_id']);

// --- VALIDATION START ---
$errors = [];



// 2. Validate Phone (Basic Check)
if (!preg_match('/^7+[0-9]{8}$/', $phone)) {
     $errors[] = "Invalid phone number.";
}

// 3. Validate Date & Time
if (empty($date) || empty($time)) {
     $errors[] = "Date and Time are required.";
} else {

     $dt = DateTime::createFromFormat('Y-m-d', $date);


     if ($dt === false || DateTime::getLastErrors() || $dt->format('Y-m-d') !== $date) {
          $errors[] = "Date must be in format YYYY-MM-DD and be a real date.";
     }
     if ($dt < new DateTime()) {
          $errors[] = "Cannot book in the past.";
          // $errors[] = $date_errors['errors'];
     }
     $t = DateTime::createFromFormat('H:i', $time);

     if ($t === false || DateTime::getLastErrors() || $t->format('H:i') !== $time) {
          $errors[] = "Time must be in format HH:MM and be a real time.";
     }
}

// 4. Validate Doctor ID

if (!is_numeric($doctor_id)) {
     $errors[] = "Invalid Doctor ID.";
} else {
     //validate the doctor_id
     $status = "active";
     $stmt = $conn->prepare("SELECT * FROM doctors where id = ? and status = ?");
     $stmt->bind_param("is", $doctor_id, $status);
     $stmt->execute();
     $result = $stmt->get_result();
     if ($result->num_rows < 0) {
          $errors[] = "Doctor is not valid or not active";
     }
}

// 5. Validate Visit Type (Service)
if (!is_numeric($service_id)) {
     $errors[] = "Invalid Visit Type selected. ";
} else {
     $status = "active";
     $stmt = $conn->prepare("SELECT * FROM service_catalog where id = ? and status = ?");
     $stmt->bind_param("is", $service_id, $status);
     $stmt->execute();
     $result = $stmt->get_result();
     if ($result->num_rows < 1) {
          $errors[] = "Visit Type is not valid or not active";
     }
}

// If any errors, stop here
if (!empty($errors)) {
     echo json_encode(["ok" => false, "message" => implode(", ", $errors)]);
     exit;
}
// --- VALIDATION END ---

$conn->begin_transaction();

try {
     // 2. Find Patient ID (Create if new)
     $patient_id = null;

     // Check if phone exists
     $stmt = $conn->prepare("SELECT person_id FROM persons WHERE phone = ?");
     $stmt->bind_param("s", $phone);
     $stmt->execute();
     $res = $stmt->get_result();

     if ($row = $res->fetch_assoc()) {
          // Patient exists
          $patient_id = $row['person_id'];
     } else {
          // Create New Person
          $stmt = $conn->prepare("INSERT INTO persons (name, phone) VALUES (?, ?)");
          $stmt->bind_param("ss", $name, $phone);
          $stmt->execute();
          $patient_id = $conn->insert_id;

          // Create New Patient Record
          $stmt = $conn->prepare("INSERT INTO patients (person_id) VALUES (?)");
          $stmt->bind_param("i", $patient_id);
          $stmt->execute();
     }

     // 3. Create Appointment
     $stmt = $conn->prepare("INSERT INTO appointments (doctor_id, person_id, planned_date, planned_time, service_id) VALUES (?, ?, ?, ?, ?)");
     $stmt->bind_param("iisss", $doctor_id, $patient_id, $date, $time, $service_id);
     $stmt->execute();
     $appointment_id = $conn->insert_id;

     $conn->commit();
     echo json_encode([
          "ok" => true,
          "message" => "Appointment booked successfully!",
          "appointment_id" => $appointment_id,
          "doctor_id" => $doctor_id,
          "patient_id" => $patient_id,
          "planned_date" => $date,
          "planned_time" => $time,
          "service_id" => $service_id
     ]);

} catch (Exception $e) {
     $conn->rollback();
     echo json_encode(["ok" => false, "message" => "Error: " . $e->getMessage() . " " . $e->getLine()]);
}
?>