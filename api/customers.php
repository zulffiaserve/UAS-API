<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$user = requireAuth();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $q = trim((string)($_GET['q'] ?? ''));
    if ($q !== '') {
        $stmt = db()->prepare(
            'SELECT id, nama, no_hp, alamat, created_at
             FROM customers
             WHERE nama LIKE :q OR no_hp LIKE :q
             ORDER BY nama ASC'
        );
        $stmt->execute(['q' => '%' . $q . '%']);
    } else {
        $stmt = db()->query('SELECT id, nama, no_hp, alamat, created_at FROM customers ORDER BY id DESC');
    }
    jsonOut(200, ['ok' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $body = readJsonBody();
    $nama = trim((string)($body['nama'] ?? ''));
    $noHp = preg_replace('/\s+/', '', trim((string)($body['no_hp'] ?? '')));
    $alamat = trim((string)($body['alamat'] ?? ''));

    if ($nama === '' || $noHp === '' || $alamat === '') {
        jsonOut(400, ['ok' => false, 'message' => 'nama, no_hp, dan alamat wajib diisi']);
    }

    $cek = db()->prepare('SELECT id FROM customers WHERE no_hp = :hp LIMIT 1');
    $cek->execute(['hp' => $noHp]);
    if ($cek->fetch()) {
        jsonOut(409, ['ok' => false, 'message' => 'Nomor HP pelanggan sudah terdaftar']);
    }

    $stmt = db()->prepare('INSERT INTO customers (nama, no_hp, alamat) VALUES (:nama, :hp, :alamat)');
    $stmt->execute(['nama' => $nama, 'hp' => $noHp, 'alamat' => $alamat]);
    $id = (int)db()->lastInsertId();

    jsonOut(201, [
        'ok' => true,
        'message' => 'Pelanggan berhasil ditambahkan',
        'data' => ['id' => $id, 'nama' => $nama, 'no_hp' => $noHp, 'alamat' => $alamat],
    ]);
}

jsonOut(405, ['ok' => false, 'message' => 'Metode tidak diizinkan']);