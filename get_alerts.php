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
    SELECT alert_type, alert_message, created_at
    FROM alerts
    WHERE phone = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();

$alerts = [];
while ($row = $result->fetch_assoc()) {
    $alerts[] = [
        "type"    => $row['alert_type'],
        "message" => $row['alert_message'],
        "time"    => $row['created_at']
    ];
}

$stmt->close();
$conn->close();

echo json_encode([
    "status" => "ok",
    "count"  => count($alerts),
    "alerts" => $alerts
]);
?>
