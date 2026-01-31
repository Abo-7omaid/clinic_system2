<?php

header("Content-Type: application/json");
require '../config.php';
include '../functions.php';



if ($_SERVER['REQUEST_METHOD'] != 'POST') {
     http_response_code(405);
     echo json_encode(["status" => "error", "ok" => false, "message" => "Method not allowed"]);
     exit;
}




$data_json = file_get_contents("php://input");
$data = json_decode($data_json, true);

if (!is_array($data)) {
     http_response_code(400);
     echo json_encode(["status" => "error", "ok" => false, "message" => "Invalid JSON body"]);
     exit;
}

$doctor_id = isset($data['doctor_id']) ? (int) $data['doctor_id'] : 0;
$date_str = isset($data['date']) ? trim($data['date']) : "";



if ($data['action'] == "fetch_schedual") {



     if ($doctor_id <= 0 || empty($date_str)) {
          http_response_code(400);
          echo json_encode(["status" => "error", "date" => $date_str, "doctor_id" => $doctor_id, "ok" => false, "message" => "Invalid JSON body"]);
          exit;
     }


     $date = DateTime::createFromFormat('Y-m-d', $date_str);

     if ($date === false) {
          http_response_code(400);
          echo json_encode(["status" => "error", "ok" => false, "message" => "Invalid date format"]);
          exit;
     }

     $day_name = $date->format('l'); // Monday, Tuesday

     $sql = 'SELECT * FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? ';
     $stmt = $conn->prepare($sql);
     $stmt->bind_param("is", $doctor_id, $day_name);
     $stmt->execute();
     $schedule = $stmt->get_result()->fetch_assoc();
     if (!$schedule || (int) $schedule['is_available'] !== 1) {
          echo json_encode([
               "ok" => false,
               "available" => false,
               "message" => "Doctor does not work on $day_name (weekly schedule)."
          ]);
          exit;
     }

     // $start_time = $schedule['start_time'];
// $end_time = $schedule['end_time'];
     $slot_min = (int) ($schedule['slot_duration'] ?? 30);

     $sql_exception = "SELECT is_available, start_time, end_time, reason
            FROM doctor_exceptions
            WHERE doctor_id = ? AND exception_date = ? ";
     $stmt = $conn->prepare($sql_exception);
     $stmt->bind_param("is", $doctor_id, $date_str);
     $stmt->execute();
     $exc = $stmt->get_result()->fetch_assoc();


     if ($exc) {
          //if there is holiday -> reject and block the appointment
          if ((int) $exc['is_available'] === 0) {
               echo json_encode([
                    "ok" => false,
                    "available" => false,
                    "message" => $exc['reason'] ? "Doctor will not work on $day_name (holiday)." : $exc['reason'],
                    "total_booking" => 0
               ]);
               exit;
          }
          //if there is exception -> use the exception time
          $start_time = $exc['start_time'];
          $end_time = $exc['end_time'];
     }

     $sql_booked = "SELECT *
               FROM appointments
               WHERE doctor_id = ? AND planned_date = ?
               AND (status IS NULL OR status NOT IN ('cancelled','no_show'))";
     $stmt = $conn->prepare($sql_booked);
     $stmt->bind_param("is", $doctor_id, $date_str);
     $stmt->execute();
     $res = $stmt->get_result();
     $booked = [];
     while ($row = $res->fetch_assoc()) {
          // normalize HH:MM
          $booked[] = $row['planned_date'];
     }

     $count = count($booked);
     if ($count >= $schedule['slot_duration']) {
          echo json_encode([
               "ok" => false,
               "available" => false,
               "message" => "Doctor is fully booked on $day_name ",
               "total_booking" => $count,

          ]);
          exit;
     } else {


          echo json_encode([
               "ok" => true,
               "available" => true,
               "doctor_id" => $doctor_id,
               "date" => $date_str,
               "day_name" => $day_name,
               // "start_time" => $start_time,
               // "end_time" => $end_time,
               // "slot_duration" => $slot_min,
               // "slots" => $available_slots,
               "booked" => $booked,
               "total_booking" => $count,
               "action" => "fetch-schedual"
          ]);
     }

}











?>