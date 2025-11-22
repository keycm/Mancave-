<?php 
include 'config.php';
// Fetch the full booking info before deleting
$bookingId = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM bookings WHERE id = '$bookingId'");
$booking = mysqli_fetch_assoc($result);

if ($booking) {
    $item_id = $booking['id'];
    $item_name = $booking['service_name']; // or whatever field you want as title
    $source = 'bookings';
    $deleted_at = date('Y-m-d H:i:s');

    // Encode all details as JSON
    $json_data = json_encode($booking, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    // Store both name and JSON in item_name column separated by a pipe (|)
    $combined = $item_name . '|' . $json_data;

    // Insert to trash_bin
    $insert = "INSERT INTO trash_bin (item_id, item_name, source, deleted_at)
               VALUES ('$item_id', '$combined', '$source', '$deleted_at')";
    mysqli_query($conn, $insert);

    // Now delete from bookings table
    mysqli_query($conn, "DELETE FROM bookings WHERE id = '$bookingId'");
}

?>