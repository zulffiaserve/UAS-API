<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

$user = requireAuth();
$method = $_SERVER['REQUEST_METHOD'] ?? 'PATCH';
if (!in_array($method, ['PATCH', 'POST'], true)) {
    jsonOut(405, ['ok' => false, 'message' => 'Gunakan metode PATCH atau POST']);
}

$body = readJsonBody();
$orderId = (int)($body['order_id'] ?? ($body['id'] ?? 0));
$status = (string)($body['status'] ?? '');

$allowed = ['diterima', 'dicuci', 'diserika', 'siap', 'diambil', 'batal'];
if ($orderId <= 0 || !in_array($status, $allowed, true)) {
    jsonOut(400, ['ok' => false, 'message' => 'order_id dan status valid wajib diisi']);
}

$stmt = db()->prepare('UPDATE orders SET status = :status WHERE id = :id');
$stmt->execute(['status' => $status, 'id' => $orderId]);
if ($stmt->rowCount() === 0) {
    $cek = db()->prepare('SELECT id FROM orders WHERE id = :id LIMIT 1');
    $cek->execute(['id' => $orderId]);
    if (!$cek->fetch()) {
        jsonOut(404, ['ok' => false, 'message' => 'Pesanan tidak ditemukan']);
    }
}

jsonOut(200, [
    'ok' => true,
    'message' => 'Status pesanan diperbarui',
    'data' => ['order_id' => $orderId, 'status' => $status],
]);