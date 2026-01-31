<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
ini_set('display_errors', 1);
error_reporting(E_ALL);
include '../config.php';

$data = file_get_contents("php://input");
$user_data = json_decode($data, true);

if (!$user_data) {
     echo json_encode(["msg" => "Invalid input data"]);
     exit;
}

$name = trim($user_data['name'] ?? '');
$email = filter_var(trim($user_data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = trim($user_data['password'] ?? '');
$role_name = strtolower(trim($user_data['role'] ?? ''));
$status = (($user_data['status'] ?? "Active") === "Active") ? 'active' : 'not_active';

// ✅ doctor profile id (selected from dropdown)
$doctor_id = intval($user_data['profile_id'] ?? 0);

if (empty($email) || empty($password) || empty($role_name)) {
     echo json_encode([
          "msg" => "Required fields missing",
          "name" => $name,
          "email" => $email,
          "role_name" => $role_name,
          "profile_id" => $doctor_id
     ]);
     exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
     echo json_encode(["msg" => "Invalid email format"]);
     exit;
}

if ($role_name === 'doctor' && $doctor_id <= 0) {
     echo json_encode(["msg" => "Doctor profile must be selected"]);
     exit;
}

// Check if email already exists
$check_sql = "SELECT id FROM users WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$check_result = $stmt->get_result();
if ($check_result && $check_result->num_rows > 0) {
     echo json_encode(["msg" => "Email already exists"]);
     exit;
}

// Map role_name to role_id
$role_sql = "SELECT role_id FROM roles WHERE LOWER(role_name) = LOWER(?) LIMIT 1";
$stmt = $conn->prepare($role_sql);
$stmt->bind_param("s", $role_name);
$stmt->execute();
$role_result = $stmt->get_result();
if (!$role_result || $role_result->num_rows === 0) {
     echo json_encode(["msg" => "Invalid role: " . $role_name]);
     exit;
}
$role_id = intval($role_result->fetch_assoc()['role_id']);

$password_hash = password_hash($password, PASSWORD_DEFAULT);

if ($role_name === 'doctor') {

     $stmt = $conn->prepare("SELECT user_id, name FROM doctors WHERE id = ? LIMIT 1");
     $stmt->bind_param("i", $doctor_id);
     $stmt->execute();
     $rows = $stmt->get_result();

     $row = $rows ? $rows->fetch_assoc() : null;

     if (!$row) {
          echo json_encode(["msg" => "Doctor profile not found"]);
          exit;
     }

     if (!empty($row['user_id'])) {
          echo json_encode(["msg" => "The profile has already an account!"]);
          exit;
     }

     // If you want to use doctor's name when name is empty:
     if (empty($name))
          $name = $row['name'] ?? '';

     $insert_sql = "INSERT INTO users (name, email, password_hash, role_id, status) VALUES (?, ?, ?, ?, ?)";
     $stmt = $conn->prepare($insert_sql);
     $stmt->bind_param("sssis", $name, $email, $password_hash, $role_id, $status);

     if ($stmt->execute()) {
          $new_user_id = $stmt->insert_id;

          $update_user = $conn->prepare("UPDATE doctors SET user_id = ? WHERE id = ?");
          $update_user->bind_param("ii", $new_user_id, $doctor_id);

          if ($update_user->execute()) {
               echo json_encode(["msg" => "inserted", "user_id" => $new_user_id]);
          } else {
               echo json_encode(["msg" => "Database error: " . $conn->error]);
          }
     } else {
          echo json_encode(["msg" => "Database error: " . $conn->error]);
     }

} else {
     echo json_encode(["msg" => "Unsupported role in this endpoint: " . $role_name]);
}

$conn->close();
?>
