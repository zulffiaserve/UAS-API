<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

$user = requireAuth();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonOut(405, ['ok' => false, 'message' => 'Gunakan metode GET']);
}

$customerId = (int)($_GET['customer_id'] ?? 0);
$noHp = trim((string)($_GET['no_hp'] ?? ''));

if ($customerId <= 0 && $noHp === '') {
    jsonOut(400, ['ok' => false, 'message' => 'Sertakan customer_id atau no_hp']);
}

if ($customerId > 0) {
    $cStmt = db()->prepare('SELECT id, nama, no_hp, alamat FROM customers WHERE id = :id LIMIT 1');
    $cStmt->execute(['id' => $customerId]);
} else {
    $cStmt = db()->prepare('SELECT id, nama, no_hp, alamat FROM customers WHERE no_hp = :hp LIMIT 1');
    $cStmt->execute(['hp' => $noHp]);
}
$customer = $cStmt->fetch();
if (!$customer) {
    jsonOut(404, ['ok' => false, 'message' => 'Pelanggan tidak ditemukan']);
}

$oStmt = db()->prepare(
    'SELECT id, kode_nota, berat_kg, paket, catatan_cucian, kategori_ai, saran_penanganan, sumber_kategori, status, created_at
     FROM orders
     WHERE pelanggan_id = :pid
     ORDER BY created_at DESC'
);
$oStmt->execute(['pid' => $customer['id']]);

jsonOut(200, [
    'ok' => true,
    'data' => [
        'customer' => $customer,
        'orders'   => $oStmt->fetchAll(),
    ],
]);