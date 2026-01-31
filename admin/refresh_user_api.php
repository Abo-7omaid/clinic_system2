<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");
ini_set('display_errors', 1);
error_reporting(E_ALL);
include '../config.php';

if (!isset($_GET['role'])) {
     $select_sql = "SELECT u.*, r.role_name, r.role_id
 FROM users u
 inner join roles r on u.role_id = r.role_id
  ";
     $stmt = $conn->prepare($select_sql);
     $stmt->execute();
     $result = $stmt->get_result();
     $data = [];
     while ($role_row = $result->fetch_assoc()) {
          $data[] = $role_row;
     }
} else {











     /////not complete
     // $role_sql = "SELECT role_name FROM roles ";
     // $stmt = $conn->prepare($role_sql);
     // $stmt->execute();
     // $role_result = $stmt->get_result();
     // if ($role_result && $role_result->num_rows > 0) {
     //      while($role_row = $role_result->fetch_assoc()){
     //           $roles [] = $role_row;
     //      }
     // }


     $role_name = $_GET["role"] ?? '';


     //role passed
     if (!empty($role_name)) {
          $role_name = htmlspecialchars($role_name);


          $select_sql = "SELECT * FROM doctors ";


          $stmt = $conn->prepare($select_sql);
          // $stmt->bind_param("s", $role_name);
          $stmt->execute();
          $result = $stmt->get_result();
          $data = [];
          while ($role_row = $result->fetch_assoc()) {
               $data[] = $role_row;
          }
     } else {

          $data = ["msg" => false];

     }

}
echo json_encode($data);

















?>
