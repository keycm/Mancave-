<?php
include 'config.php';
session_start();

// Optional: check for admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$bookings = [];
// Updated query to fetch user email as well
$sql = "SELECT b.*, u.email 
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        WHERE b.deleted_at IS NULL
        ORDER BY b.id DESC";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // We stored time in the 'vehicle_type' field
        $row['time'] = $row['vehicle_type']; 
        $bookings[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($bookings);
exit;