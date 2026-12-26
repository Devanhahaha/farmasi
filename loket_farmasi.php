<?php
session_start();
require_once('conf/conf.php');
header("Cache-Control: no-store, no-cache, must-revalidate");
date_default_timezone_set("Asia/Bangkok");
$defaultTgl = date('Y-m-d');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kontrol Loket Farmasi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { --or: #ff3d00; --or-dark: #c2410c; --bg: #f4f6f9; --line: #e2e8f0; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: var(--bg); color: #1e293b; }
    header { background: linear-gradient(90deg, #dd2c00, #ff3d00); color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .wrap { max-width: 1200px; margin: 16px auto; padding: 0 16px; }
    .toolbar { background: #fff; border: 1px solid var(--line); border-top: 4px solid var(--or); border-radius: 10px; padding: 12px 14px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
    input, select { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
    .card { background: #fff; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #fff7ed; color: var(--or-dark); text-align: left; padding: 10px; font-size: 12px; border-bottom: 2px solid #fdba74; }
    td { padding: 10px; border-bottom: 1px solid var(--line); font-size: 13px; vertical-align: middle; }
    button { border: 0; border-radius: 8px; padding: 7px 11px; font-weight: 700; cursor: pointer; font-size: 12px; margin-right: 4px; }
    .btn-call { background: #ff3d00; color: #fff; }
    .btn-repeat { background: #ea580c; color: #fff; }
    .btn-ready { background: #16a34a; color: #fff; }
    .btn-done { background: #475569; color: #fff; }
    .toast { position: fixed; right: 16px; bottom: 16px; background: #0f172a; color: #fff; padding: 10px 14px; border-radius: 8px; display: none; font-size: 13px; }
  </style>
</head>
<body>
  <header>
    <div><strong>LOKET FARMASI — KONTROL PANGGILAN</strong></div>
    <div>
      <label>Loket:
        <select id="loket">
          <option value="Loket Farmasi 1">Loket Farmasi 1</option>
          <option value="Loket Farmasi 2">Loket Farmasi 2</option>
          <option value="Loket Racikan">Loket Racikan</option>
        </select>
      </label>
    </div>
  </header>

  <div class="wrap">
    <div class="toolbar">
      <input type="date" id="tglFilter" value="<?php echo htmlspecialchars($defaultTgl, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="text" id="cari" placeholder="Cari No. Resep / Nama Pasien..." style="min-width:240px;">
      <select id="jenisFilter">
        <option value="ALL">Semua Jenis</option>
        <option value="NONRACIKAN">Non-Racikan</option>
        <option value="RACIKAN">Racikan</option>
      </select>
      <button type="button" class="btn-call" onclick="muatDaftar()">Refresh</button>
    </div>

    <div class="card">
      <table>
        <thead>
          <tr>
            <th>No. Resep</th>
            <th>No. Rawat</th>
            <th>Nama Pasien</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi Loket</th>
          </tr>
        </thead>
        <tbody id="tbodyAntrian">
          <tr><td colspan="6">Memuat daftar resep...</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="toast" id="toast"></div>

  <script>
    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.style.display = 'block';
      clearTimeout(window._t);
      window._t = setTimeout(() => t.style.display = 'none', 2500);
    }

    function kirimAksi(row, aksi) {
      const fd = new FormData();
      fd.append('no_resep', row.no_resep);
      fd.append('no_rawat', row.no_rawat);
      fd.append('nama_pasien', row.nama_pasien);
      fd.append('jenis', row.jenis);
      fd.append('loket', document.getElementById('loket').value);
      fd.append('aksi', aksi);

      fetch('api_panggil_farmasi.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
          if (res.ok) {
            showToast(`Aksi ${aksi.toUpperCase()} untuk ${row.no_resep}`);
            muatDaftar();
          } else {
            showToast(res.message || 'Gagal memproses');
          }
        })
        .catch(() => showToast('Koneksi ke server gagal'));
    }

    function muatDaftar() {
      const tgl = encodeURIComponent(document.getElementById('tglFilter').value);
      const q = encodeURIComponent(document.getElementById('cari').value.trim());
      const jenis = encodeURIComponent(document.getElementById('jenisFilter').value);
      fetch(`api_antrian_aktif.php?mode=daftar&tgl=${tgl}&q=${q}&jenis=${jenis}&_=${Date.now()}`)
        .then(r => r.json())
        .then(rows => {
          const tb = document.getElementById('tbodyAntrian');
          if (!Array.isArray(rows) || !rows.length) {
            tb.innerHTML = '<tr><td colspan="6">Tidak ada resep pada tanggal/filter ini.</td></tr>';
            return;
          }
          tb.innerHTML = rows.map(r => {
            const payload = encodeURIComponent(JSON.stringify(r));
            return `<tr>
              <td><strong>${r.no_resep}</strong></td>
              <td>${r.no_rawat}</td>
              <td>${r.nama_pasien}</td>
              <td>${r.jenis}</td>
              <td>${r.status_panggil || 'MENUNGGU'}</td>
              <td>
                <button class="btn-call" onclick='kirimAksi(JSON.parse(decodeURIComponent("${payload}")), "panggil")'>Panggil</button>
                <button class="btn-repeat" onclick='kirimAksi(JSON.parse(decodeURIComponent("${payload}")), "ulang")'>Ulang</button>
                <button class="btn-ready" onclick='kirimAksi(JSON.parse(decodeURIComponent("${payload}")), "siap")'>Siap</button>
                <button class="btn-done" onclick='kirimAksi(JSON.parse(decodeURIComponent("${payload}")), "selesai")'>Selesai</button>
              </td>
            </tr>`;
          }).join('');
        });
    }

    document.getElementById('tglFilter').addEventListener('change', muatDaftar);
    document.getElementById('cari').addEventListener('input', muatDaftar);
    document.getElementById('jenisFilter').addEventListener('change', muatDaftar);
    muatDaftar();
    setInterval(muatDaftar, 5000);
  </script>
</body>
</html>