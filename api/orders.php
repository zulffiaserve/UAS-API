<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$user = requireAuth();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $sql = "SELECT o.id, o.kode_nota, o.pelanggan_id, c.nama AS nama_pelanggan, c.no_hp,
                   o.berat_kg, o.paket, o.catatan_cucian, o.kategori_ai, o.saran_penanganan,
                   o.sumber_kategori, o.status, o.created_at
            FROM orders o
            JOIN customers c ON c.id = o.pelanggan_id
            WHERE o.status NOT IN ('diambil', 'batal')
            ORDER BY CASE WHEN o.paket = 'kilat' THEN 0 ELSE 1 END ASC, o.created_at ASC";
    $stmt = db()->query($sql);
    jsonOut(200, ['ok' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $body = readJsonBody();
    $pelangganId = (int)($body['pelanggan_id'] ?? 0);
    $beratKg = (float)($body['berat_kg'] ?? 0);
    $paket = (string)($body['paket'] ?? 'reguler');
    $catatan = trim((string)($body['catatan_cucian'] ?? ''));
    $kategoriAi = (string)($body['kategori_ai'] ?? 'biasa');
    $saran = trim((string)($body['saran_penanganan'] ?? ''));
    $sumber = (string)($body['sumber_kategori'] ?? 'manual');

    if ($pelangganId <= 0 || $beratKg <= 0) {
        jsonOut(400, ['ok' => false, 'message' => 'pelanggan_id dan berat_kg (> 0) wajib diisi']);
    }
    if (!in_array($paket, ['reguler', 'kilat'], true)) {
        jsonOut(400, ['ok' => false, 'message' => 'paket harus reguler atau kilat']);
    }
    if (!in_array($kategoriAi, ['biasa', 'noda', 'rawan_luntur'], true)) {
        $kategoriAi = 'biasa';
    }
    if (!in_array($sumber, ['ai', 'manual'], true)) {
        $sumber = 'manual';
    }

    $cekC = db()->prepare('SELECT id FROM customers WHERE id = :id LIMIT 1');
    $cekC->execute(['id' => $pelangganId]);
    if (!$cekC->fetch()) {
        jsonOut(404, ['ok' => false, 'message' => 'Pelanggan tidak ditemukan']);
    }

    $kodeNota = 'LND-' . date('YmdHis') . '-' . random_int(100, 999);
    $stmt = db()->prepare(
        'INSERT INTO orders (kode_nota, pelanggan_id, berat_kg, paket, catatan_cucian, kategori_ai, saran_penanganan, sumber_kategori, status)
         VALUES (:kode, :pid, :berat, :paket, :catatan, :kat, :saran, :sumber, :status)'
    );
    $stmt->execute([
        'kode'    => $kodeNota,
        'pid'     => $pelangganId,
        'berat'   => $beratKg,
        'paket'   => $paket,
        'catatan' => $catatan !== '' ? $catatan : null,
        'kat'     => $kategoriAi,
        'saran'   => $saran !== '' ? $saran : null,
        'sumber'  => $sumber,
        'status'  => 'diterima',
    ]);

    jsonOut(201, [
        'ok' => true,
        'message' => 'Pesanan laundry berhasil dibuat',
        'data' => [
            'id'              => (int)db()->lastInsertId(),
            'kode_nota'       => $kodeNota,
            'pelanggan_id'    => $pelangganId,
            'berat_kg'        => $beratKg,
            'paket'           => $paket,
            'kategori_ai'     => $kategoriAi,
            'sumber_kategori' => $sumber,
            'status'          => 'diterima',
        ],
    ]);
}

jsonOut(405, ['ok' => false, 'message' => 'Metode tidak diizinkan']);