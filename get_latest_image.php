<?php
// get_latest_image.php
require 'config.php';

header('Content-Type: application/json');

$sql = "SELECT image_path FROM greeting_image ORDER BY uploaded_at DESC LIMIT 1";
$res = $conn->query($sql);

if ($res && $row = $res->fetch_assoc()) {
    echo json_encode([
        'success' => true,
        'image_path' => $row['image_path']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'image_path' => null
    ]);
}




