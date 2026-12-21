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
    body {
      font-family: system-ui, sans-serif;
      background-color: #f0f7ff;
      background-image:
        radial-gradient(circle at 15% 20%, rgba(186,230,253,.55) 0 3px, transparent 4px),
        radial-gradient(circle at 82% 70%, rgba(2,132,199,.10) 0 5px, transparent 6px),
        radial-gradient(circle at 78% 18%, rgba(186,230,253,.45) 0 9px, transparent 10px),
        linear-gradient(145deg, #f0f7ff 0%, #e0f2fe 100%);
      background-size: 90px 90px, 130px 130px, 170px 170px, 100% 100%;
      margin: 0;
      display: grid;
      place-items: center;
      min-height: 100vh;
      padding: 24px;
      box-sizing: border-box;
      color: #0f172a;
    }
    .card {
      background: #fff;
      padding: 36px 40px;
      border: 1px solid #bae6fd;
      border-radius: 18px;
      width: 100%;
      max-width: 420px;
      box-sizing: border-box;
      box-shadow: 0 10px 30px rgba(2,132,199,.12);
    }
    .brand { text-align: center; margin-bottom: 24px; }
    .brand-logo {
      width: 96px;
      height: 96px;
      object-fit: contain;
      display: block;
      margin: 0 auto 12px;
      border: 2px solid #0284c7;
      border-radius: 50%;
      background: #e0f2fe;
      box-shadow: 0 4px 12px rgba(2,132,199,.15);
    }
    .brand h2 { margin: 0; color: #0284c7; font-size: 22px; font-weight: 800; letter-spacing: -.5px; }
    .brand-tagline { display: block; margin-top: 2px; font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #0369a1; font-weight: 600; }
    .brand h3 { margin: 12px 0 4px; font-size: 18px; color: #0f172a; font-weight: 700; }
    .brand p { margin: 0; color: #64748b; font-size: 13px; line-height: 1.5; }
    label { display: block; font-size: 14px; margin-bottom: 6px; color: #1e293b; font-weight: 700; }
    input {
      width: 100%;
      height: 44px;
      box-sizing: border-box;
      padding: 12px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      margin-bottom: 16px;
      background: #fff;
      font-size: 15px;
      color: #0f172a;
    }
    input:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2,132,199,.18); }
    button {
      width: 100%;
      height: 46px;
      padding: 10px;
      border: 0;
      border-radius: 8px;
      background: #0284c7;
      color: #fff;
      font-weight: 700;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(2,132,199,.2);
    }
    button:hover, button:focus-visible { background: #0369a1; }
    .err { color: #b91c1c; font-size: 13px; margin-top: 10px; min-height: 18px; }
    .forgot { margin-top: 16px; text-align: center; color: #64748b; font-size: 13px; }
    .forgot a { color: #0369a1; text-decoration: none; font-weight: 600; }
    .forgot a:hover, .forgot a:focus-visible { text-decoration: underline; }
  </style>
</head>
<body>
  <form class="card" id="loginForm">
    <div class="brand">
      <img class="brand-logo" src="laundry-logo.svg" alt="Logo Laundry API">
      <h2>laundry</h2>
      <span class="brand-tagline">Fresh &amp; Clean</span>
      <h3>Login</h3>
      <p>Masuk untuk mengelola pelanggan, antrean, dan catatan AI.</p>
    </div>
    <label for="username">Username</label>
    <input id="username" name="username" value="petugas1" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" value="laundry123" required>
    <button type="submit">Masuk</button>
    <div class="err" id="errMsg"></div>
    <div class="forgot">Lupa password? <a href="mailto:admin@laundry.local">Hubungi Admin</a></div>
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