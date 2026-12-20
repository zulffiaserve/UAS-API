<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Laundry - Petugas</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f4f7f5; margin: 0; color: #1e293b; }
    header { background: #1f6f54; color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
    main { max-width: 1100px; margin: 20px auto; padding: 0 16px; display: grid; gap: 16px; }
    .grid2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; }
    .card { background: #fff; padding: 16px; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.05); }
    h2 { margin: 0 0 12px; font-size: 16px; }
    label { display: block; font-size: 12px; font-weight: 600; margin-top: 8px; }
    input, select, textarea { width: 100%; box-sizing: border-box; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 4px; }
    button { margin-top: 10px; padding: 8px 12px; border: 0; border-radius: 8px; background: #1f6f54; color: #fff; font-weight: 600; cursor: pointer; }
    button.sec { background: #475569; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { border-bottom: 1px solid #e2e8f0; padding: 8px; text-align: left; vertical-align: top; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; background: #e2e8f0; }
    .kilat { background: #fee2e2; color: #991b1b; }
    .msg { font-size: 12px; margin-top: 8px; color: #0f766e; }
  </style>
</head>
<body>
  <header>
    <div><strong>Laundry API</strong> — <span id="userInfo">Petugas</span></div>
    <button class="sec" id="logoutBtn" style="margin:0">Keluar</button>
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
          <button type="button" class="sec" id="aiBtn">Analisis Catatan (AI)</button>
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
      <table>
        <thead>
          <tr>
            <th>Nota</th><th>Pelanggan</th><th>Paket</th><th>Berat</th>
            <th>Kategori &amp; Sumber</th><th>Catatan / Saran</th><th>Status</th>
          </tr>
        </thead>
        <tbody id="queueBody"></tbody>
      </table>
    </section>
  </main>
  <script>
    const token = localStorage.getItem('laundry_token');
    if (!token) location.href = 'index.php';
    const user = JSON.parse(localStorage.getItem('laundry_user') || '{}');
    document.getElementById('userInfo').textContent = user.nama || user.username || 'Petugas';

    let sumberKategori = 'manual';
    const authHeaders = { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token };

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
          <td>
            <select onchange="updateStatus(${o.id}, this.value)">
              ${['diterima','dicuci','diserika','siap','diambil','batal'].map(s =>
                `<option value="${s}" ${o.status === s ? 'selected' : ''}>${s}</option>`
              ).join('')}
            </select>
          </td>
        </tr>
      `).join('') || '<tr><td colspan="7">Tidak ada antrean aktif.</td></tr>';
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
      if (!catatan) { aiMsg.textContent = 'Isi catatan cucian dulu.'; return; }
      aiMsg.textContent = 'Memproses AI...';
      const { res, data } = await api('../api/ai/analyze-note.php', {
        method: 'POST',
        body: JSON.stringify({ catatan_cucian: catatan })
      });
      if (res.ok && data.data) {
        document.getElementById('oKategori').value = data.data.kategori_ai;
        document.getElementById('oSaran').value = data.data.saran_penanganan || '';
        sumberKategori = 'ai';
        aiMsg.textContent = 'Saran AI dimuat. Silakan tinjau lalu simpan.';
      } else {
        sumberKategori = 'manual';
        aiMsg.textContent = data.message || 'Fallback manual aktif.';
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