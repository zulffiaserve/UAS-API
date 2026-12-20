<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Petugas - Laundry API</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f4f7f5; margin: 0; display: grid; place-items: center; min-height: 100vh; }
    .card { background: #fff; padding: 24px; border-radius: 12px; width: 100%; max-width: 360px; box-shadow: 0 8px 24px rgba(0,0,0,.06); }
    h1 { margin: 0 0 6px; font-size: 20px; }
    p { margin: 0 0 18px; color: #555; font-size: 13px; }
    label { display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; }
    input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 12px; }
    button { width: 100%; padding: 10px; border: 0; border-radius: 8px; background: #1f6f54; color: #fff; font-weight: 600; cursor: pointer; }
    .err { color: #b91c1c; font-size: 13px; margin-top: 8px; min-height: 18px; }
  </style>
</head>
<body>
  <form class="card" id="loginForm">
    <h1>Login Petugas</h1>
    <p>Masuk untuk mengelola pelanggan, antrean, dan catatan AI.</p>
    <label for="username">Username</label>
    <input id="username" name="username" value="petugas1" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" value="laundry123" required>
    <button type="submit">Masuk</button>
    <div class="err" id="errMsg"></div>
  </form>
  <script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const errEl = document.getElementById('errMsg');
      errEl.textContent = '';
      const res = await fetch('../api/auth/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          username: document.getElementById('username').value.trim(),
          password: document.getElementById('password').value
        })
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.ok) {
        errEl.textContent = json.message || 'Login gagal';
        return;
      }
      localStorage.setItem('laundry_token', json.data.token);
      localStorage.setItem('laundry_user', JSON.stringify(json.data.user));
      location.href = 'dashboard.php';
    });
  </script>
</body>
</html>