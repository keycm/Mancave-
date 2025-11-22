<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    echo "Unauthorized";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Fetch image info before deleting
    $result = $conn->query("SELECT * FROM gallery WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $imagePath = $row['image_path'];
        $description = $row['description'] ?? 'No description';

        // Store to trash_bin (keep image path in JSON)
        $jsonData = json_encode(['image_path' => $imagePath]);
        $itemNameWithJson = mysqli_real_escape_string($conn, $description . '|' . $jsonData);

        $insertTrash = "
            INSERT INTO trash_bin (item_id, item_name, source, deleted_at)
            VALUES ($id, '$itemNameWithJson', 'gallery', NOW())
        ";
        if (!$conn->query($insertTrash)) {
            echo "Failed to move to trash: " . $conn->error;
            exit;
        }

        // Delete only from gallery table (do NOT unlink image)
        $conn->query("DELETE FROM gallery WHERE id = $id");

        echo "deleted";
    } else {
        echo "Image not found.";
    }
}
?>
