<?php
session_start();
$customerId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$phone = isset($_GET['phone']) ? trim($_GET['phone']) : '';
$token = $_SESSION['api_token'] ?? $_SESSION['token'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Pesanan Pelanggan</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; background: #f6f7f9; color: #222; }
    .card { background: #fff; padding: 20px; border-radius: 10px; max-width: 960px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border-bottom: 1px solid #e5e7eb; padding: 10px; text-align: left; font-size: 14px; }
    th { background: #f1f5f9; }
    .back { display: inline-block; margin-bottom: 12px; text-decoration: none; color: #0f766e; font-weight: bold; }
    .muted { color: #64748b; font-size: 13px; }
  </style>
</head>
<body>
  <div class="card">
    <a class="back" href="dashboard.php">&larr; Kembali ke Dashboard</a>
    <h2>Riwayat Pesanan Pelanggan</h2>
    <div id="info" class="muted">Memuat riwayat...</div>
    <table>
      <thead>
        <tr>
          <th>Tanggal Pesan</th>
          <th>Nota</th>
          <th>Paket</th>
          <th>Berat</th>
          <th>Kategori</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="rows"></tbody>
    </table>
  </div>

  <script>
    const params = new URLSearchParams(window.location.search);
    const id = params.get('id') || '';
    const phone = params.get('phone') || '';
    const sessionToken = <?php echo json_encode($token); ?>;
    const localToken = localStorage.getItem('api_token') || localStorage.getItem('token') || '';
    const token = sessionToken || localToken;

    const query = id ? `id=${encodeURIComponent(id)}` : `phone=${encodeURIComponent(phone)}`;
    const headers = token ? { 'Authorization': `Bearer ${token}` } : {};

    fetch(`../api/customers/history.php?${query}`, { headers })
      .then(async (res) => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(data.message || `HTTP ${res.status}`);
        return data;
      })
      .then((data) => {
        const customer = data.customer || data.data?.customer || {};
        const orders = data.orders || data.history || data.data?.orders || data.data || [];
        document.getElementById('info').textContent =
          `Pelanggan: ${customer.nama || customer.name || '-'} | No. HP: ${customer.no_hp || customer.phone || phone || '-'}`;

        const tbody = document.getElementById('rows');
        if (!Array.isArray(orders) || orders.length === 0) {
          tbody.innerHTML = '<tr><td colspan="6">Belum ada riwayat pesanan.</td></tr>';
          return;
        }
        tbody.innerHTML = orders.map((o) => `
          <tr>
            <td>${o.created_at || o.tanggal || '-'}</td>
            <td>${o.kode_nota || o.nota || '-'}</td>
            <td>${o.paket || '-'}</td>
            <td>${o.berat_kg ?? o.berat ?? '-'} kg</td>
            <td>${o.kategori_final || o.kategori || '-'}</td>
            <td>${o.status || '-'}</td>
          </tr>
        `).join('');
      })
      .catch((err) => {
        document.getElementById('info').textContent =
          `Gagal memuat riwayat (${err.message}). Cek token/endpoint api/customers/history.php.`;
      });
  </script>
</body>
</html>
