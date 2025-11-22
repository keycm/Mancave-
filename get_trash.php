<?php
include 'config.php';
session_start();

// Optional: check for admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$trash_items = [];
$sql = "SELECT * FROM trash_bin ORDER BY deleted_at DESC";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $trash_items[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($trash_items);
exit;