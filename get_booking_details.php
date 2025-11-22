<?php
session_start();
include 'config.php';
header('Content-Type: application/json');

// --- SECURITY CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$id = $_GET['id'] ?? 0;
if (empty($id)) {
    echo json_encode(['error' => 'No ID provided']);
    exit();
}

$stmt = $conn->prepare("SELECT b.*, u.email 
                        FROM bookings b
                        LEFT JOIN users u ON b.user_id = u.id
                        WHERE b.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if ($booking) {
    echo json_encode($booking);
} else {
    echo json_encode(['error' => 'Booking not found']);
}
?>