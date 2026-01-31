<?php
/**
 * SCHEDULES API
 * Handles fetching doctors, fetching schedules, and saving weekly schedules.
 */

header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- ROUTING --- //

if ($method === 'GET') {
    if ($action === 'fetch_doctors') {
        fetch_doctors($conn);
    } elseif ($action === 'fetch_schedule' && isset($_GET['doctor_id'])) {
        fetch_doctor_schedule($conn, $_GET['doctor_id']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Invalid GET Action']);
    }

} elseif ($method === 'POST') {
    // Save Schedule
    $data = json_decode(file_get_contents('php://input'), true);
    save_doctor_schedule($conn, $data);

} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid Request Method']);
}


// --- FUNCTIONS --- //

function fetch_doctors($conn) {
    // Ideally, only active doctors
    $sql = "SELECT id, name, specialty FROM doctors WHERE status='active'";
    $result = $conn->query($sql);
    
    $doctors = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $doctors]);
}

function fetch_doctor_schedule($conn, $doctor_id) {
    $doctor_id = intval($doctor_id);
    // Fetch generic weekly template
    $sql = "SELECT * FROM doctor_schedules WHERE doctor_id = $doctor_id";
    $result = $conn->query($sql);
    
    $schedule = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $schedule[$row['day_of_week']] = $row;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $schedule]);
}

function save_doctor_schedule($conn, $data) {
    if (!isset($data['doctor_id']) || !isset($data['schedule'])) {
        echo json_encode(['status' => 'error', 'msg' => 'Missing data']);
        return;
    }
    
    $doctor_id = intval($data['doctor_id']);
    $schedule = $data['schedule']; // Array of day objects
    
    // Using Transaction for atomicity
    $conn->begin_transaction();
    
    try {
        foreach ($schedule as $dayObj) {
            $day = $conn->real_escape_string($dayObj['day']);
            $start = $conn->real_escape_string($dayObj['start_time']);
            $end = $conn->real_escape_string($dayObj['end_time']);
            $is_available = intval($dayObj['is_available']);
            $slot_duration = isset($dayObj['slot_duration']) ? intval($dayObj['slot_duration']) : 30;
            
            // Check if entry exists
            $check = $conn->query("SELECT id FROM doctor_schedules WHERE doctor_id=$doctor_id AND day_of_week='$day'");
            
            if ($check->num_rows > 0) {
                // UPDATE
                $sql = "UPDATE doctor_schedules SET 
                        start_time='$start', 
                        end_time='$end', 
                        is_available=$is_available,
                        slot_duration=$slot_duration 
                        WHERE doctor_id=$doctor_id AND day_of_week='$day'";
                if (!$conn->query($sql)) {
                    throw new Exception("Error updating $day: " . $conn->error);
                }
            } else {
                // INSERT
                $sql = "INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration, is_available)
                        VALUES ($doctor_id, '$day', '$start', '$end', $slot_duration, $is_available)";
                if (!$conn->query($sql)) {
                    throw new Exception("Error inserting $day: " . $conn->error);
                }
            }
        }
        
        $conn->commit();
        echo json_encode(['status' => 'success', 'msg' => 'Schedule saved successfully']);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
    }
}

$conn->close();
?>
