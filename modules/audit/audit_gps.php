<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

$u = is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : [];
$role = (string)($u['role'] ?? $_SESSION['user_role'] ?? '');
if (!in_array($role, ['admin', 'bendahara', 'pimpinan'], true)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Akses ditolak']);
    exit;
}

$raw = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($raw)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Payload tidak valid']);
    exit;
}

$logId = (int)($raw['log_id'] ?? 0);
$lat = isset($raw['lat']) ? (float)$raw['lat'] : null;
$lng = isset($raw['lng']) ? (float)$raw['lng'] : null;

if ($lat === null || $lng === null || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Koordinat di luar batas']);
    exit;
}

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=db_donasi_yatim;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

if ($logId > 0) {
    $stmt = $pdo->prepare(
        "UPDATE donation_usage_logs
         SET gps_lat = :lat, gps_lng = :lng
         WHERE id = :id"
    );
    $stmt->execute([':lat' => $lat, ':lng' => $lng, ':id' => $logId]);
} else {
    $stmt = $pdo->prepare(
        "UPDATE donation_usage_logs
         SET gps_lat = :lat, gps_lng = :lng
         WHERE user_role = :role
         ORDER BY id DESC LIMIT 1"
    );
    $stmt->execute([':lat' => $lat, ':lng' => $lng, ':role' => $role]);
}

echo json_encode(['ok' => true, 'updated' => $stmt->rowCount()]);
