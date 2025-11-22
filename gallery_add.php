<?php
include 'config.php';

$sql = "SELECT * FROM gallery ORDER BY uploaded_at DESC";
$result = $conn->query($sql);

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row;
}

header('Content-Type: application/json');
echo json_encode($images);
?>
