<?php
header("Content-Type: application/json; charset=utf-8");
require 'db.php';

$phone = $_GET['phone'] ?? null;

if (!$phone) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing phone number."]);
    exit;
}

$stmt = $conn->prepare("
    SELECT latitude, longitude, created_at
    FROM locations
    WHERE phone = ?
    ORDER BY created_at DESC
    LIMIT 1
");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "ok",
        "lat"    => (float)$row['latitude'],
        "lng"    => (float)$row['longitude'],
        "time"   => $row['created_at']
    ]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "No location found for this phone."]);
}

$stmt->close();
$conn->close();
?>
