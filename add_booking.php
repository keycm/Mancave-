<?php
session_start();
include 'config.php';
header('Content-Type: application/json');

// --- SECURITY CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

try {
    // Get data from form
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $service = $_POST['service'] ?? '';
    $time = $_POST['time'] ?? '';
    $date = $_POST['date'] ?? '';
    $remarks = $_POST['remarks'] ?? '';

    if (empty($full_name) || empty($email) || empty($service) || empty($time) || empty($date)) {
        throw new Exception('Please fill in all required fields.');
    }

    // --- Find or Create User ---
    $user_id = null;
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User exists
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
    } else {
        // User does not exist, create a new one
        $placeholder_password = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $stmt_create = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt_create->bind_param("sss", $full_name, $email, $placeholder_password);
        if ($stmt_create->execute()) {
            $user_id = $stmt_create->insert_id;
        } else {
            throw new Exception('Failed to create new user account.');
        }
        $stmt_create->close();
    }
    $stmt->close();

    if ($user_id === null) {
        throw new Exception('Could not find or create user.');
    }

    // --- Insert Booking ---
    $sql = "INSERT INTO bookings (user_id, service, vehicle_type, preferred_date, full_name, special_requests, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, 'approved', NOW())";
            
    $stmt_book = $conn->prepare($sql);
    // Note: We are saving 'time' into the 'vehicle_type' column as per your setup
    $stmt_book->bind_param("isssss", $user_id, $service, $time, $date, $full_name, $remarks);

    if ($stmt_book->execute()) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception('Failed to save reservation: ' . $stmt_book->error);
    }
    $stmt_book->close();

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>