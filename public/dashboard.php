<?php
declare(strict_types=1);
session_start();
$sessionToken = $_SESSION['api_token'] ?? $_SESSION['token'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Laundry - Petugas</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f0f7ff; margin: 0; color: #0f172a; font-size: 16px; }
    header { background: #0284c7; color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
    main { max-width: 1100px; margin: 20px auto; padding: 0 16px; display: grid; gap: 16px; }
    .grid2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; }
    .card { background: #e0f2fe; padding: 24px; border: 1px solid #bae6fd; border-radius: 16px; box-shadow: 0 8px 24px rgba(2,132,199,.12); }
    h2 { margin: 0 0 16px; font-size: 16px; color: #0369a1; }
    label { display: block; font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 12px; }
    input, select, textarea { width: 100%; min-height: 44px; box-sizing: border-box; padding: 10px 12px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 5px; font-size: 15px; }
    textarea { min-height: 74px; resize: vertical; }
    button { margin-top: 12px; padding: 10px 14px; border: 0; border-radius: 8px; background: #0284c7; color: #fff; font-weight: 700; font-size: 15px; cursor: pointer; }
    button:hover:not(:disabled), button:focus-visible:not(:disabled) { background: #0369a1; }
    button:disabled { cursor: not-allowed; opacity: .65; }
    #logoutBtn { margin: 0; background: transparent; border: 1px solid #fff; color: #fff; padding: 8px 14px; }
    #logoutBtn:hover, #logoutBtn:focus-visible { background: #fff; color: #0369a1; }
    button.ai-btn { position: relative; z-index: 2; display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 10px 16px; background: #0284c7; color: #fff; box-shadow: 0 4px 10px rgba(2,132,199,.25); transition: transform .15s ease, background .15s ease, box-shadow .15s ease; }
    button.ai-btn:hover:not(:disabled), button.ai-btn:focus-visible:not(:disabled) { background: #0369a1; transform: translateY(-2px); box-shadow: 0 7px 14px rgba(2,132,199,.35); }
    button.ai-btn:active:not(:disabled) { transform: translateY(0); }
    button.ai-btn:disabled { cursor: not-allowed; opacity: .65; box-shadow: none; }
    .btn-riwayat { display: inline-block; margin: 0; padding: 7px 11px; border-radius: 6px; background: #0284c7; color: #fff; font-weight: 700; text-decoration: none; white-space: nowrap; }
    .btn-riwayat:hover, .btn-riwayat:focus-visible { background: #0369a1; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 15px; }
    th { background: #bae6fd; color: #0369a1; font-weight: 700; }
    th, td { border: 1px solid #bae6fd; padding: 10px; text-align: left; vertical-align: middle; }
    tbody tr:nth-child(odd) { background: #fff; }
    tbody tr:nth-child(even) { background: #f0f7ff; }
    tbody tr:hover { background: #e0f2fe; }
    th.col-status, td.col-status { min-width: 138px; white-space: nowrap; }
    table select.status-select {
      width: 100%;
      min-width: 126px;
      height: 42px;
      padding: 6px 28px 6px 10px;
      font-size: 14px;
      box-sizing: border-box;
    }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; background: #e2e8f0; }
    .kilat { background: #fee2e2; color: #991b1b; }
    .msg { font-size: 12px; margin-top: 8px; color: #0f766e; }
  </style>
</head>
<body>
  <header>
    <div style="display:flex;align-items:center;gap:12px;">
      <span style="width:44px;height:44px;flex-shrink:0;border-radius:50%;overflow:hidden;background:#ffffff;display:flex;align-items:center;justify-content:center;padding:2px;border:2px solid rgba(255,255,255,.85);box-shadow:0 2px 8px rgba(0,0,0,.12);box-sizing:border-box;">
        <img src="laundry-logo.svg" alt="Logo Laundry API" style="width:100%;height:100%;object-fit:contain;">
      </span>
      <span>Laundry API &mdash; <span id="userInfo">Petugas 1</span></span>
    </div>
    <button type="button" id="logoutBtn">Keluar</button>
  </header>
  <main>
    <div class="grid2">
      <section class="card">
        <h2>1. Pelanggan Baru</h2>
        <form id="custForm">
          <label>Nama</label><input id="cNama" required>
          <label>No. HP (unik)</label><input id="cHp" required>
          <label>Alamat</label><input id="cAlamat" required>
          <button type="submit">Simpan Pelanggan</button>
          <div class="msg" id="cMsg"></div>
        </form>
      </section>
      <section class="card">
        <h2>2. Buat Pesanan &amp; Analisis AI</h2>
        <form id="orderForm">
          <label>Pelanggan</label>
          <select id="oCustomer" required></select>
          <label>Berat (kg)</label>
          <input id="oBerat" type="number" step="0.1" min="0.1" value="2.0" required>
          <label>Paket</label>
          <select id="oPaket">
            <option value="reguler">reguler</option>
            <option value="kilat">kilat</option>
          </select>
          <label>Catatan Cucian</label>
          <textarea id="oCatatan" rows="2" placeholder="Contoh: kemeja putih ada noda kopi"></textarea>
          <button type="button" class="ai-btn" id="aiBtn">&#10024; Analisis Catatan (AI)</button>
          <div class="msg" id="aiMsg"></div>
          <label>Kategori (review manual sebelum simpan)</label>
          <select id="oKategori">
            <option value="biasa">biasa</option>
            <option value="noda">noda</option>
            <option value="rawan_luntur">rawan_luntur</option>
          </select>
          <label>Saran Penanganan</label>
          <input id="oSaran" placeholder="Pisahkan warna / rendam noda">
          <button type="submit">Simpan Pesanan</button>
          <div class="msg" id="oMsg"></div>
        </form>
      </section>
    </div>

    <section class="card">
      <h2>3. Antrean Aktif (Kilat dulu, lalu terlama)</h2>
      <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nota</th><th>Pelanggan</th><th>Paket</th><th>Berat</th>
            <th>Kategori &amp; Sumber</th><th>Catatan / Saran</th><th class="col-status">Status</th><th>Riwayat</th>
          </tr>
        </thead>
        <tbody id="queueBody"></tbody>
      </table>
      </div>
    </section>
  </main>
  <script>
    const sessionToken = <?php echo json_encode($sessionToken); ?>;
    const token = sessionToken
      || localStorage.getItem('laundry_token')
      || localStorage.getItem('api_token')
      || localStorage.getItem('token')
      || '';
    if (!token) location.href = 'index.php';
    const user = JSON.parse(localStorage.getItem('laundry_user') || '{}');
    document.getElementById('userInfo').textContent = user.nama || user.username || 'Petugas';

    let sumberKategori = 'manual';
    const authHeaders = { 'Content-Type': 'application/json' };
    if (token) authHeaders.Authorization = 'Bearer ' + token;

    document.getElementById('logoutBtn').onclick = () => {
      localStorage.removeItem('laundry_token');
      localStorage.removeItem('laundry_user');
      location.href = 'index.php';
    };

    async function api(url, opts = {}) {
      const res = await fetch(url, { ...opts, headers: { ...authHeaders, ...(opts.headers || {}) } });
      if (res.status === 401) { localStorage.removeItem('laundry_token'); location.href = 'index.php'; }
      return { res, data: await res.json().catch(() => ({})) };
    }

    async function loadCustomers() {
      const { data } = await api('../api/customers.php');
      const sel = document.getElementById('oCustomer');
      sel.innerHTML = (data.data || []).map(c => `<option value="${c.id}">${c.nama} (${c.no_hp})</option>`).join('');
    }

    async function loadQueue() {
      const { data } = await api('../api/orders.php');
      const rows = data.data || [];
      document.getElementById('queueBody').innerHTML = rows.map(o => `
        <tr>
          <td><strong>${o.kode_nota}</strong></td>
          <td>${o.nama_pelanggan}<br><small>${o.no_hp}</small></td>
          <td><span class="badge ${o.paket === 'kilat' ? 'kilat' : ''}">${o.paket}</span></td>
          <td>${o.berat_kg} kg</td>
          <td>${o.kategori_ai} <small>(${o.sumber_kategori})</small></td>
          <td>${o.catatan_cucian || '-'}<br><small>${o.saran_penanganan || ''}</small></td>
          <td class="col-status">
            <select class="status-select" onchange="updateStatus(${o.id}, this.value)">
              ${['diterima','dicuci','diserika','siap','diambil','batal'].map(s =>
                `<option value="${s}" ${o.status === s ? 'selected' : ''}>${s}</option>`
              ).join('')}
            </select>
          </td>
          <td><a class="btn-riwayat" href="customer-history.php?id=${encodeURIComponent(o.pelanggan_id)}">Riwayat</a></td>
        </tr>
      `).join('') || '<tr><td colspan="8">Tidak ada antrean aktif.</td></tr>';
    }

    window.updateStatus = async (orderId, status) => {
      await api('../api/orders/status.php', {
        method: 'PATCH',
        body: JSON.stringify({ order_id: orderId, status })
      });
      loadQueue();
    };

    document.getElementById('custForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const { res, data } = await api('../api/customers.php', {
        method: 'POST',
        body: JSON.stringify({
          nama: document.getElementById('cNama').value.trim(),
          no_hp: document.getElementById('cHp').value.trim(),
          alamat: document.getElementById('cAlamat').value.trim()
        })
      });
      document.getElementById('cMsg').textContent = data.message || (res.ok ? 'Tersimpan' : 'Gagal');
      if (res.ok) { e.target.reset(); loadCustomers(); }
    });

    document.getElementById('aiBtn').addEventListener('click', async () => {
      const catatan = document.getElementById('oCatatan').value.trim();
      const aiMsg = document.getElementById('aiMsg');
      const aiBtn = document.getElementById('aiBtn');
      if (!catatan) { aiMsg.textContent = 'Isi catatan cucian dulu.'; return; }

      aiBtn.disabled = true;
      aiBtn.setAttribute('aria-busy', 'true');
      aiBtn.textContent = 'Memproses AI...';
      aiMsg.textContent = 'Memproses AI...';

      try {
        const { res, data } = await api('../api/ai/analyze-note.php', {
          method: 'POST',
          body: JSON.stringify({ catatan_cucian: catatan })
        });
        if (res.ok && data.data) {
          document.getElementById('oKategori').value = data.data.kategori_ai;
          document.getElementById('oSaran').value = data.data.saran_penanganan || '';
          sumberKategori = 'ai';
          aiMsg.textContent = data.message || 'Saran AI dimuat. Silakan tinjau lalu simpan.';
        } else {
          sumberKategori = 'manual';
          aiMsg.textContent = data.message || 'Analisis AI gagal. Pilih kategori secara manual.';
          if (data.detail) aiMsg.textContent += ' Detail: ' + data.detail;
        }
      } catch (error) {
        sumberKategori = 'manual';
        aiMsg.textContent = 'Gagal memanggil analisis AI: ' +
          (error instanceof Error ? error.message : 'Kesalahan jaringan.');
      } finally {
        aiBtn.disabled = false;
        aiBtn.removeAttribute('aria-busy');
        aiBtn.textContent = 'Analisis Catatan (AI)';
      }
    });

    document.getElementById('orderForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const { res, data } = await api('../api/orders.php', {
        method: 'POST',
        body: JSON.stringify({
          pelanggan_id: Number(document.getElementById('oCustomer').value),
          berat_kg: Number(document.getElementById('oBerat').value),
          paket: document.getElementById('oPaket').value,
          catatan_cucian: document.getElementById('oCatatan').value.trim(),
          kategori_ai: document.getElementById('oKategori').value,
          saran_penanganan: document.getElementById('oSaran').value.trim(),
          sumber_kategori: sumberKategori
        })
      });
      document.getElementById('oMsg').textContent = data.message || (res.ok ? 'Pesanan dibuat' : 'Gagal');
      if (res.ok) {
        sumberKategori = 'manual';
        document.getElementById('oCatatan').value = '';
        document.getElementById('oSaran').value = '';
        loadQueue();
      }
    });

    loadCustomers();
    loadQueue();
  </script>
</body>
</html>
