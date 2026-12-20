<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonOut(405, ['ok' => false, 'message' => 'Gunakan metode POST']);
}

$body = readJsonBody();
$username = trim((string)($body['username'] ?? ''));
$password = (string)($body['password'] ?? '');

if ($username === '' || $password === '') {
    jsonOut(400, ['ok' => false, 'message' => 'Username dan password wajib diisi']);
}

$stmt = db()->prepare('SELECT id, username, nama, password_hash FROM users WHERE username = :u LIMIT 1');
$stmt->execute(['u' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, (string)$user['password_hash'])) {
    jsonOut(401, ['ok' => false, 'message' => 'Username atau password salah']);
}

$token = bin2hex(random_bytes(32));
$upd = db()->prepare('UPDATE users SET api_token = :t WHERE id = :id');
$upd->execute(['t' => $token, 'id' => $user['id']]);

jsonOut(200, [
    'ok' => true,
    'message' => 'Login berhasil',
    'data' => [
        'token' => $token,
        'user'  => [
            'id'       => (int)$user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama'],
        ],
    ],
]);