<?php
require 'config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$id = intval($_POST['id']);
$action = $_POST['action'] ?? 'restore';

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing ID']);
    exit;
}

$conn->begin_transaction();

try {
    // Fetch trash row
    $stmt = $conn->prepare("SELECT * FROM trash_bin WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0)
        throw new Exception("Trash item not found");
    $trash = $res->fetch_assoc();
    $stmt->close();

    if ($action === 'restore') {

        // Inquiries Restore
        if ($trash['source'] === 'inquiries') {
            // Split username + JSON
            $parts = explode('|', $trash['item_name'], 2);
            $username = $parts[0];              // display only
            $jsonData = $parts[1] ?? null;      // restore from JSON

            if (!$jsonData)
                throw new Exception("No data to restore for inquiry");

            $data = json_decode($jsonData, true);
            if (!is_array($data))
                throw new Exception("Invalid JSON data in trash for inquiry");

            $stmt = $conn->prepare("
                INSERT INTO inquiries (username, email, message, attachment, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "ssssss",
                $data['username'],
                $data['email'],
                $data['message'],
                $data['attachment'],
                $data['status'],
                $data['created_at']
            );
            $stmt->execute();
            $stmt->close();
        }

        // Bookings Restore
        elseif ($trash['source'] === 'bookings') {
            $chk = $conn->prepare("SELECT id FROM bookings WHERE id=?");
            $chk->bind_param("i", $trash['item_id']);
            $chk->execute();
            $chkRes = $chk->get_result();

            if ($chkRes->num_rows > 0) {
                $upd = $conn->prepare("UPDATE bookings SET deleted_at=NULL WHERE id=?");
                $upd->bind_param("i", $trash['item_id']);
                $upd->execute();
                $upd->close();
            } else {
                $stmt = $conn->prepare("INSERT INTO bookings (id) VALUES (?)");
                $stmt->bind_param("i", $trash['item_id']);
                $stmt->execute();
                $stmt->close();
            }
            $chk->close();
        }


        // Gallery Restore
        elseif ($trash['source'] === 'gallery') {
            $parts = explode('|', $trash['item_name'], 2);
            $description = $parts[0];
            $jsonData = $parts[1] ?? null;
            $data = $jsonData ? json_decode($jsonData, true) : [];

            if (empty($data['image_path'])) {
                throw new Exception("No image path found in trash data.");
            }

            $stmt = $conn->prepare("INSERT INTO gallery (image_path, description, uploaded_at) VALUES (?, ?, NOW())");
            $stmt->bind_param("ss", $data['image_path'], $description);
            $stmt->execute();
            $stmt->close();
        }


        // Services Restore
        elseif ($trash['source'] === 'services') {
            $parts = explode('|', $trash['item_name'], 2);
            $serviceName = $parts[0];
            $jsonData = $parts[1] ?? null;

            if (!$jsonData)
                throw new Exception("No data to restore for service");

            $data = json_decode($jsonData, true);
            if (!is_array($data))
                throw new Exception("Invalid JSON data in trash for service");

            $stmt = $conn->prepare("
        INSERT INTO services (name, description, price, duration, image)
        VALUES (?, ?, ?, ?, ?)
    ");
            $stmt->bind_param(
                "ssdss",
                $serviceName,
                $data['description'],
                $data['price'],
                $data['duration'],
                $data['image']
            );
            $stmt->execute();
            $stmt->close();
            
        } 

        // Delete trash row
        $stmt = $conn->prepare("DELETE FROM trash_bin WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Restored successfully']);
        exit;
    }

    // Permanent Delete
    elseif ($action === 'permanent_delete') {
        $source_table_map = [
            'bookings' => 'bookings',
            'services' => 'services',
            'gallery' => 'gallery',
            'inquiries' => 'inquiries'
        ];

        $table = $source_table_map[$trash['source']] ?? null;
        if ($table) {
            $chk = $conn->prepare("SELECT id FROM `{$table}` WHERE id=?");
            $chk->bind_param("i", $trash['item_id']);
            $chk->execute();
            $chkRes = $chk->get_result();
            if ($chkRes->num_rows > 0) {
                $delSrc = $conn->prepare("DELETE FROM `{$table}` WHERE id=?");
                $delSrc->bind_param("i", $trash['item_id']);
                $delSrc->execute();
                $delSrc->close();
            }
            $chk->close();
        }

        $stmt = $conn->prepare("DELETE FROM trash_bin WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Permanently deleted']);
        exit;
    } else {
        throw new Exception("Unknown action '{$action}'");
    }

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
