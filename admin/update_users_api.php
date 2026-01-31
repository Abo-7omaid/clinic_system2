<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
ini_set('display_errors', 1);
error_reporting(E_ALL);
include '../config.php';

// Get JSON input
$data = file_get_contents("php://input");
$user_data = json_decode($data, true);

if (!$user_data) {
     echo json_encode(["msg" => "Invalid input data"]);
     exit;
}

// $full_name = $conn->real_escape_string($user_data['full_name'] ?? '');
$email = filter_var(trim($user_data['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $user_data['password'] ?? '';
$status = ($user_data['status'] === "Active") ? 'active' : 'not_active';
$id = isset($user_data['user_id']) ? $user_data['user_id'] : null;
$id = intval($id);

// Basic validation
if (empty($email) || empty($id)) {
     echo json_encode([
          "msg" => "Required fields missing",
          "email" => $email,
          "password" => $password,
          "id" => $id
     ]);
     exit;
}

// Check if email already exists
$check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("si", $email, $id);
$stmt->execute();
$check_result = $stmt->get_result();
if ($check_result && $check_result->num_rows > 0) {
     echo json_encode(["msg" => "Email already exists"]);
     exit;
} else {

     // update user without pass
     if (empty($password)) {
          $update_sql = "UPDATE  users set  email = ? , status = ? WHERE id = ?";
          $stmt = $conn->prepare($update_sql);
          $stmt->bind_param("ssi", $email, $status, $id);
     } else {
          $password_hash = password_hash($password, PASSWORD_DEFAULT);
          $update_sql = "UPDATE  users set  email = ? , password_hash = ? , status = ? WHERE id = ?";
          $stmt = $conn->prepare($update_sql);
          $stmt->bind_param("sssi", $email, $password_hash, $status, $id);
     }

     if ($stmt->execute()) {
          echo json_encode(["msg" => "Updated successfully"]);
     } else {
          echo json_encode(["msg" => "Database error: " . $conn->error]);
     }
}















$conn->close();
?>
