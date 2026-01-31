<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
include '../config.php';

// Get JSON input
$data = file_get_contents("php://input");
$user_data = json_decode($data, true);

if (!$user_data || !isset($user_data['user_id'])) {
     echo json_encode(["msg" => "Invalid input data"]);
     exit;
}

$user_id = intval($user_data['user_id']);

// Basic validation
if ($user_id <= 0) {
     echo json_encode(["msg" => "Invalid user ID"]);
     exit;
}

// Check if user exists
$check_sql = "SELECT id FROM users WHERE id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$check_result = $stmt->get_result();
if ($check_result->num_rows === 0) {
     echo json_encode(["msg" => "User not found"]);
     exit;
}

// Perform deletion
// The DB schema handles relations via ON DELETE SET NULL for doctors/patients
// If user_roles table exists and has ON DELETE RESTRICT, we might need to clear it first


$delete_sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($delete_sql);
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
     echo json_encode(["msg" => "deleted", "status" => "success"]);
} else {
     echo json_encode(["msg" => "Database error: " . $conn->error]);
}

$conn->close();
?>
