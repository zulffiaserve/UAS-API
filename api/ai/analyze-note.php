<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/omni.php';

$user = requireAuth();
if (($_SERVER['REQUEST_METHOD'] ?? 'POST') !== 'POST') {
    jsonOut(405, ['ok' => false, 'message' => 'Gunakan metode POST']);
}

$body = readJsonBody();
$catatan = trim((string)($body['catatan_cucian'] ?? ''));
if ($catatan === '') {
    jsonOut(400, ['ok' => false, 'message' => 'catatan_cucian wajib diisi']);
}

$cfg = omniConfig();
if ($cfg['api_key'] === '' || $cfg['model'] === '') {
    jsonOut(503, [
        'ok' => false,
        'fallback_manual' => true,
        'message' => 'Konfigurasi AI belum diatur; silakan pilih kategori dan saran penanganan secara manual.',
        'allowed_categories' => ['biasa', 'noda', 'rawan_luntur'],
    ]);
}

$payload = [
    'model' => $cfg['model'],
    'temperature' => 0.1,
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Klasifikasikan catatan cucian laundry ke dalam JSON murni tanpa markdown: {"kategori":"biasa|noda|rawan_luntur","saran":"..."}',
        ],
        [
            'role' => 'user',
            'content' => $catatan,
        ],
    ],
];

$ch = curl_init($cfg['endpoint']);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => (int)$cfg['timeout'],
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $cfg['api_key'],
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
]);

$raw = curl_exec($ch);
$curlErr = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($raw === false || $httpCode < 200 || $httpCode >= 300) {
    jsonOut(503, [
        'ok' => false,
        'fallback_manual' => true,
        'message' => 'Layanan AI sedang lambat atau gagal; silakan tinjau/isi kategori secara manual.',
        'detail' => $curlErr !== '' ? $curlErr : ('HTTP ' . $httpCode),
        'allowed_categories' => ['biasa', 'noda', 'rawan_luntur'],
    ]);
}

$decoded = json_decode($raw, true);
$content = (string)($decoded['choices'][0]['message']['content'] ?? '');
$clean = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($content));
$parsed = json_decode((string)$clean, true);

$kategori = (string)($parsed['kategori'] ?? 'biasa');
if (!in_array($kategori, ['biasa', 'noda', 'rawan_luntur'], true)) {
    $kategori = 'biasa';
}
$saran = trim((string)($parsed['saran'] ?? 'Pisahkan cucian sesuai warna dan periksa label kain.'));

jsonOut(200, [
    'ok' => true,
    'message' => 'Analisis AI selesai; tinjau sebelum menyimpan pesanan',
    'data' => [
        'kategori_ai'      => $kategori,
        'saran_penanganan' => $saran,
        'sumber_kategori'  => 'ai',
    ],
]);