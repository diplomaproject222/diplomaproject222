<?php
// يستقبل: phone, lat, lng, (اختياري) alert_message, alert_type

header("Content-Type: application/json; charset=utf-8");
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST method is allowed."]);
    exit;
}

$phone        = $_POST['phone'] ?? null;
$lat          = $_POST['lat'] ?? null;
$lng          = $_POST['lng'] ?? null;
$alertMessage = $_POST['alert_message'] ?? null;
$alertType    = $_POST['alert_type'] ?? 'info';

if (!$phone || !$lat || !$lng) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing parameters (phone, lat, lng)."]);
    exit;
}

$lat = floatval($lat);
$lng = floatval($lng);

// حفظ الموقع
$stmt = $conn->prepare("INSERT INTO locations (phone, latitude, longitude) VALUES (?, ?, ?)");
$stmt->bind_param("sdd", $phone, $lat, $lng);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error (location): " . $conn->error]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// حفظ تنبيه (اختياري)
if (!empty($alertMessage)) {
    $stmtAlert = $conn->prepare("
        INSERT INTO alerts (phone, alert_type, alert_message)
        VALUES (?, ?, ?)
    ");
    $stmtAlert->bind_param("sss", $phone, $alertType, $alertMessage);
    $stmtAlert->execute();
    $stmtAlert->close();
}

echo json_encode(["status" => "ok", "message" => "Location (and alert if exists) saved successfully."]);
$conn->close();
?>

