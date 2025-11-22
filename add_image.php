<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = basename($_FILES['image']['name']);
        $targetDir = "uploads/";
        $uniqueName = time() . '_' . $imageName;
        $targetFile = $targetDir . $uniqueName;
        $description = $_POST['description'] ?? '';

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO gallery (image_path, description) VALUES (?, ?)");
            $stmt->bind_param("ss", $targetFile, $description);
            $stmt->execute();
            echo "success";
            exit;
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Invalid image.";
    }
}

?>
