<?php
/**
 * ROLES API
 * Handles fetching, creating, and deleting user roles.
 */

header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST");

require_once '../config.php'; // Database connection

// 1. Get Request Method
$method = $_SERVER['REQUEST_METHOD'];

// 2. Handle Requests
if ($method === 'GET') {
    // Fetch All Roles
    fetch_roles($conn);

} elseif ($method === 'POST') {
    // Add New Role
    $data = json_decode(file_get_contents('php://input'), true);
    add_role($conn, $data);

} elseif ($method === 'DELETE') {
    // Delete Role (Optional, simplistic implementation)
    // Expecting: roles_api.php?id=...
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    delete_role($conn, $id);

} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid Request Method']);
}

// --- Functions --- //

function fetch_roles($conn)
{
    $sql = "SELECT * FROM roles ORDER BY role_id ASC";
    $result = $conn->query($sql);

    $roles = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $roles[] = $row;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $roles]);
}

function add_role($conn, $data)
{
    if (!isset($data['role_name']) || empty(trim($data['role_name']))) {
        echo json_encode(['status' => 'error', 'msg' => 'Role name is required']);
        return;
    }

    $role_name = $conn->real_escape_string(trim($data['role_name']));

    // Check if exists
    $check = $conn->query("SELECT role_id FROM roles WHERE role_name = '$role_name'");
    if ($check->num_rows > 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Role already exists']);
        return;
    }

    $sql = "INSERT INTO roles (role_name) VALUES ('$role_name')";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'msg' => 'Role added successfully']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Database Error: ' . $conn->error]);
    }
}

function delete_role($conn, $id)
{
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Invalid ID']);
        return;
    }

    // Check if role is in use (optional safeguard)
    // $check = $conn->query("SELECT id FROM users WHERE role_id = $id");
    // if ($check->num_rows > 0) { ... }

    $sql = "DELETE FROM roles WHERE role_id = $id";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'msg' => 'Role deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Database Error: ' . $conn->error]);
    }
}

$conn->close();
?>
