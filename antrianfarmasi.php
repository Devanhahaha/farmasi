<?php
session_start();
require_once('conf/conf.php');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
date_default_timezone_set("Asia/Bangkok");

$koneksi = null;
if (function_exists('bukakoneksi')) {
    $koneksi = bukakoneksi();
} elseif (function_exists('koneksi')) {
    $koneksi = koneksi();
}
if (!$koneksi && isset($GLOBALS['koneksi'])) {
    $koneksi = $GLOBALS['koneksi'];
}
if (!$koneksi && isset($GLOBALS['konektor'])) {
    $koneksi = $GLOBALS['konektor'];
}

$namaInstansi = 'INSTALASI FARMASI';
$alamatInstansi = '';
if ($koneksi) {
    $rsSet = mysqli_query($koneksi, "SELECT nama_instansi, alamat_instansi FROM setting LIMIT 1");
    if ($rsSet && ($rowSet = mysqli_fetch_assoc($rsSet))) {
        if (!empty($rowSet['nama_instansi'])) $namaInstansi = $rowSet['nama_instansi'];
        if (!empty($rowSet['alamat_instansi'])) $alamatInstansi = $rowSet['alamat_instansi'];
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Antrian Farmasi — <?php echo htmlspecialchars($namaInstansi, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root {
      --or: #ff3d00;
      --or-deep: #c2410c;
      --or-soft: #fff7ed;
      --or-border: #fdba74;
      --bg: #f1f5f9;
      --card: #ffffff;
      --ink: #0f172a;
      --muted: #475569;
      --line: #e2e8f0;
      --ok: #15803d;
      --ok-bg: #dcfce7;
      --call-bg: #ffedd5;
    }

    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      min-height: 100vh;
      background: var(--bg);
      color: var(--ink);
      font-family: "Segoe UI", Arial, sans-serif;
      overflow-x: hidden;
    }

    .app {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header.topbar {
      background: linear-gradient(90deg, #9a3412 0%, #dd2c00 45%, #ff3d00 100%);
      color: #fff;
      padding: clamp(10px, 1.4vw, 18px) clamp(14px, 2vw, 28px);
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
      box-shadow: 0 4px 16px rgba(154, 52, 18, 0.25);
    }

    .brand-title {
      font-size: clamp(18px, 2.2vw, 32px);
      font-weight: 800;
      letter-spacing: 0.3px;
      line-height: 1.15;
    }

    .brand-sub {
      font-size: clamp(11px, 1.1vw, 15px);
      opacity: 0.92;
      margin-top: 2px;
    }

    .meta-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .clock-box {
      background: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.35);
      border-radius: 10px;
      padding: 6px 12px;
      text-align: right;
      line-height: 1.15;
    }

    .clock-time {
      font-size: clamp(16px, 1.8vw, 26px);
      font-weight: 800;
      font-variant-numeric: tabular-nums;
    }

    .clock-date {
      font-size: clamp(11px, 0.95vw, 13px);
      opacity: 0.95;
    }

    .btn-pill {
      border: 0;
      border-radius: 999px;
      padding: 8px 14px;
      font-weight: 700;
      font-size: clamp(12px, 1vw, 14px);
      cursor: pointer;
      transition: transform 0.12s ease, opacity 0.15s ease;
    }
    .btn-pill:active { transform: scale(0.97); }
    .btn-white { background: #fff; color: var(--or-deep); }
    .btn-outline { background: transparent; color: #fff; border: 1.5px solid rgba(255,255,255,0.85); }

    .audio-badge {
      font-size: clamp(11px, 0.95vw, 13px);
      background: rgba(15, 23, 42, 0.32);
      padding: 6px 11px;
      border-radius: 999px;
      white-space: nowrap;
    }

    .call-banner {
      display: none;
      margin: clamp(10px, 1.4vw, 18px) clamp(12px, 2vw, 24px) 0;
      padding: clamp(12px, 1.6vw, 22px) clamp(16px, 2.2vw, 28px);
      border-radius: 16px;
      background: linear-gradient(90deg, #fff7ed 0%, #ffedd5 100%);
      border: 3px solid var(--or);
      box-shadow: 0 10px 28px rgba(255, 61, 0, 0.16);
      animation: pulseBanner 1.6s ease-in-out infinite;
    }

    @keyframes pulseBanner {
      0%, 100% { border-color: #ff3d00; }
      50% { border-color: #f59e0b; }
    }

    .call-tag {
      display: inline-block;
      background: var(--or);
      color: #fff;
      font-weight: 800;
      font-size: clamp(11px, 1vw, 14px);
      padding: 3px 10px;
      border-radius: 999px;
      margin-bottom: 6px;
      text-transform: uppercase;
    }

    .call-main {
      font-size: clamp(22px, 3.1vw, 48px);
      font-weight: 900;
      color: #7c2d12;
      line-height: 1.1;
    }

    .call-sub {
      font-size: clamp(14px, 1.6vw, 24px);
      font-weight: 700;
      color: var(--or-deep);
      margin-top: 6px;
    }

    .grid {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: clamp(12px, 1.6vw, 22px);
      padding: clamp(12px, 1.6vw, 22px);
      align-content: start;
    }

    @media (max-width: 900px) {
      .grid { grid-template-columns: 1fr; }
    }

    .panel {
      background: var(--card);
      border: 1px solid var(--line);
      border-top: 5px solid var(--or);
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      min-height: 360px;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }

    .panel-head {
      background: var(--or-soft);
      border-bottom: 1px solid var(--or-border);
      padding: 12px 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
    }

    .panel-title {
      font-size: clamp(16px, 1.6vw, 24px);
      font-weight: 800;
      color: var(--or-deep);
    }

    .panel-count {
      background: var(--or);
      color: #fff;
      font-weight: 800;
      font-size: clamp(12px, 1.1vw, 15px);
      padding: 4px 12px;
      border-radius: 999px;
      font-variant-numeric: tabular-nums;
    }

    .table-wrap {
      width: 100%;
      overflow: auto;
      flex: 1;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      position: sticky;
      top: 0;
      background: #fff;
      color: var(--muted);
      font-size: clamp(11px, 1vw, 14px);
      text-transform: uppercase;
      letter-spacing: 0.4px;
      text-align: left;
      padding: 10px 14px;
      border-bottom: 2px solid var(--line);
    }

    td {
      padding: clamp(9px, 1vw, 14px) 14px;
      border-bottom: 1px solid var(--line);
      font-size: clamp(13px, 1.25vw, 19px);
      vertical-align: middle;
    }

    tr.is-calling {
      background: var(--call-bg);
      font-weight: 700;
    }

    .badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: clamp(10px, 0.9vw, 13px);
      font-weight: 800;
      background: #e2e8f0;
      color: #334155;
    }
    .badge.DIPANGGIL { background: #ff3d00; color: #fff; }
    .badge.SIAP { background: var(--ok-bg); color: var(--ok); }
    .badge.SELESAI { background: #cbd5e1; color: #475569; }

    footer.foot {
      background: #fff;
      border-top: 1px solid var(--line);
      padding: 8px 20px;
      font-size: 12px;
      color: var(--muted);
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
    }
  </style>
</head>
<body>
<div class="app" id="tvApp">
  <header class="topbar">
    <div>
      <div class="brand-title">ANTRIAN FARMASI — <?php echo htmlspecialchars($namaInstansi, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php if ($alamatInstansi !== ''): ?>
        <div class="brand-sub"><?php echo htmlspecialchars($alamatInstansi, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
    </div>

    <div class="meta-bar">
      <button id="btnAudio" type="button" class="btn-pill btn-white">Aktifkan Suara</button>
      <button id="btnTesSuara" type="button" class="btn-pill btn-outline">Tes Suara</button>
      <span id="statusSuara" class="audio-badge">Menunggu klik</span>
      <audio id="belAntrian" src="assets/audio/dingdong.mp3" preload="auto"></audio>

      <div class="clock-box">
        <div class="clock-time" id="jamNow">--:--:--</div>
        <div class="clock-date" id="tglNow">-</div>
      </div>
    </div>
  </header>

  <section id="bannerPanggilan" class="call-banner" aria-live="polite">
    <div class="call-tag">Sedang Dipanggil</div>
    <div id="bannerJudul" class="call-main">-</div>
    <div id="bannerSub" class="call-sub">-</div>
  </section>

  <main class="grid">
    <section class="panel">
      <div class="panel-head">
        <div class="panel-title">OBAT NON-RACIKAN</div>
        <div class="panel-count" id="countNon">0</div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No. Resep</th>
              <th>Nama Pasien</th>
              <th>Loket</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="tbodyNon">
            <tr><td colspan="4">Memuat antrian...</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="panel">
      <div class="panel-head">
        <div class="panel-title">OBAT RACIKAN</div>
        <div class="panel-count" id="countRac">0</div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No. Resep</th>
              <th>Nama Pasien</th>
              <th>Loket</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="tbodyRac">
            <tr><td colspan="4">Memuat antrian...</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <footer class="foot">
    <span>Sinkronisasi otomatis setiap 1,5 detik (panggilan) &amp; 5 detik (daftar)</span>
    <span id="syncInfo">Terakhir sinkron: -</span>
  </footer>
</div>

<script>
(() => {
  const btnAudio = document.getElementById('btnAudio');
  const btnTes = document.getElementById('btnTesSuara');
  const statusSuara = document.getElementById('statusSuara');
  const bel = document.getElementById('belAntrian');
  const banner = document.getElementById('bannerPanggilan');
  const bannerJudul = document.getElementById('bannerJudul');
  const bannerSub = document.getElementById('bannerSub');
  const tbodyNon = document.getElementById('tbodyNon');
  const tbodyRac = document.getElementById('tbodyRac');
  const countNon = document.getElementById('countNon');
  const countRac = document.getElementById('countRac');
  const syncInfo = document.getElementById('syncInfo');

  let audioUnlocked = false;
  let lastTriggerKey = '';
  let isSpeaking = false;
  let watchdogTimer = null;
  const voiceQueue = [];
  const activeUtterances = new Set();

  function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, m => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
  }

  function updateJam() {
    const now = new Date();
    document.getElementById('jamNow').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById('tglNow').textContent = now.toLocaleDateString('id-ID', {
      weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'
    });
  }
  setInterval(updateJam, 1000);
  updateJam();

  if (window.ResizeObserver) {
    const ro = new ResizeObserver(() => {
      document.documentElement.style.setProperty('--tv-w', `${window.innerWidth}px`);
    });
    ro.observe(document.getElementById('tvApp'));
  }

  function setStatus(msg) {
    if (statusSuara) statusSuara.textContent = msg;
  }

  function pilihVoiceID() {
    if (!('speechSynthesis' in window)) return null;
    const voices = window.speechSynthesis.getVoices() || [];
    return (
      voices.find(v => /id[-_]ID/i.test(v.lang)) ||
      voices.find(v => /^id/i.test(v.lang)) ||
      voices.find(v => /indonesia/i.test(v.name)) ||
      null
    );
  }

  if ('speechSynthesis' in window) {
    window.speechSynthesis.onvoiceschanged = () => {
      const v = pilihVoiceID();
      if (audioUnlocked) {
        setStatus(v ? `Suara Aktif (${v.name})` : 'Suara Aktif (Default)');
      }
    };
  }

  function unlockAudio() {
    audioUnlocked = true;
    if (bel) {
      bel.muted = true;
      bel.play().then(() => {
        bel.pause();
        bel.currentTime = 0;
        bel.muted = false;
      }).catch(() => {
        bel.muted = false;
      });
    }
    if ('speechSynthesis' in window) {
      window.speechSynthesis.getVoices();
      const ping = new SpeechSynthesisUtterance(' ');
      ping.volume = 0;
      activeUtterances.add(ping);
      ping.onend = ping.onerror = () => activeUtterances.delete(ping);
      try { window.speechSynthesis.speak(ping); } catch (_) {}
    }
    const v = pilihVoiceID();
    if (btnAudio) btnAudio.textContent = 'Suara Aktif';
    setStatus(v ? `Suara Aktif (${v.name})` : 'Suara Aktif (Default)');
    flushVoiceQueue();
  }

  btnAudio?.addEventListener('click', unlockAudio);

  function tampilkanBanner(data) {
    if (!banner || !bannerJudul || !bannerSub) return;
    const jenisLabel = data.jenis === 'RACIKAN' ? 'OBAT RACIKAN' : 'OBAT NON-RACIKAN';
    bannerJudul.textContent = `RESEP ${data.no_resep} — ${data.nama_pasien}`;
    bannerSub.textContent = `${jenisLabel} • Silakan menuju ${data.loket || 'Loket Farmasi 1'}`;
    banner.style.display = 'block';
  }

  function selesaiItem() {
    clearTimeout(watchdogTimer);
    isSpeaking = false;
    flushVoiceQueue();
  }

  function bicaraTTS(teks) {
    if (!('speechSynthesis' in window)) {
      setStatus('Browser tidak mendukung TTS');
      selesaiItem();
      return;
    }

    window.speechSynthesis.resume();
    const u = new SpeechSynthesisUtterance(teks);
    const voice = pilihVoiceID();
    if (voice) u.voice = voice;
    u.lang = 'id-ID';
    u.rate = 0.94;
    u.pitch = 1.0;
    u.volume = 1.0;

    activeUtterances.add(u);
    u.onstart = () => setStatus('Sedang memanggil...');
    u.onend = () => {
      activeUtterances.delete(u);
      const v = pilihVoiceID();
      setStatus(v ? `Suara Aktif (${v.name})` : 'Suara Aktif (Default)');
      selesaiItem();
    };
    u.onerror = (e) => {
      activeUtterances.delete(u);
      setStatus(`TTS error: ${e.error || 'gagal'}`);
      selesaiItem();
    };

    clearTimeout(watchdogTimer);
    watchdogTimer = setTimeout(() => {
      activeUtterances.delete(u);
      selesaiItem();
    }, 18000);

    try {
      window.speechSynthesis.speak(u);
    } catch (_) {
      activeUtterances.delete(u);
      selesaiItem();
    }
  }

  function mainkanBelLaluTTS(teks) {
    let sudahJalan = false;
    const lanjut = () => {
      if (sudahJalan) return;
      sudahJalan = true;
      bicaraTTS(teks);
    };

    if (!bel || !bel.getAttribute('src')) {
      lanjut();
      return;
    }

    bel.currentTime = 0;
    bel.onended = lanjut;
    bel.onerror = lanjut;

    const timerBel = setTimeout(lanjut, 2500);
    const p = bel.play();
    if (p && typeof p.then === 'function') {
      p.then(() => {
        bel.addEventListener('ended', () => {
          clearTimeout(timerBel);
          lanjut();
        }, { once: true });
      }).catch(() => {
        clearTimeout(timerBel);
        lanjut();
      });
    } else {
      clearTimeout(timerBel);
      lanjut();
    }
  }

  function flushVoiceQueue() {
    if (isSpeaking || !voiceQueue.length || !audioUnlocked) return;
    const item = voiceQueue.shift();
    isSpeaking = true;
    tampilkanBanner(item.data);
    mainkanBelLaluTTS(item.teks);
  }

  function antrikanPanggilan(data) {
    const jenisLabel = data.jenis === 'RACIKAN' ? 'obat racikan' : 'obat non racikan';
    const loket = data.loket || 'Loket Farmasi 1';
    const teks = `Atas nama ${data.nama_pasien}, ${jenisLabel}, silakan menuju ${loket}.`;
    voiceQueue.push({ data, teks });
    tampilkanBanner(data);
    if (!audioUnlocked) {
      setStatus('Ada panggilan — klik Aktifkan Suara');
      return;
    }
    flushVoiceQueue();
  }

  btnTes?.addEventListener('click', () => {
    unlockAudio();
    antrikanPanggilan({
      no_resep: 'TEST-01',
      nama_pasien: 'Uji Suara Farmasi',
      jenis: 'NONRACIKAN',
      loket: 'Loket Farmasi 1'
    });
  });

  function renderRows(tbody, rows) {
    if (!Array.isArray(rows) || !rows.length) {
      tbody.innerHTML = '<tr><td colspan="4">Belum ada antrian.</td></tr>';
      return;
    }
    tbody.innerHTML = rows.map(r => {
      const st = escapeHtml(r.status_panggil || 'MENUNGGU');
      const cls = st === 'DIPANGGIL' ? 'is-calling' : '';
      return `<tr class="${cls}">
        <td><strong>${escapeHtml(r.no_resep)}</strong></td>
        <td>${escapeHtml(r.nama_pasien)}</td>
        <td>${escapeHtml(r.loket || 'Loket Farmasi 1')}</td>
        <td><span class="badge ${st}">${st}</span></td>
      </tr>`;
    }).join('');
  }

  function muatDaftar() {
    fetch(`api_antrian_aktif.php?mode=daftar&_=${Date.now()}`)
      .then(r => r.json())
      .then(rows => {
        if (!Array.isArray(rows)) return;
        const non = rows.filter(r => r.jenis !== 'RACIKAN');
        const rac = rows.filter(r => r.jenis === 'RACIKAN');
        countNon.textContent = non.length;
        countRac.textContent = rac.length;
        renderRows(tbodyNon, non);
        renderRows(tbodyRac, rac);
        syncInfo.textContent = `Terakhir sinkron: ${new Date().toLocaleTimeString('id-ID', { hour12: false })}`;
      })
      .catch(() => {});
  }

  function cekPanggilanBaru() {
    fetch(`api_antrian_aktif.php?mode=latest&_=${Date.now()}`)
      .then(r => r.json())
      .then(data => {
        if (!data || !data.no_resep) return;
        const key = `${data.id}-${data.panggil_ke}-${data.updated_at}`;
        if (key === lastTriggerKey) return;
        lastTriggerKey = key;
        antrikanPanggilan(data);
      })
      .catch(() => {});
  }

  muatDaftar();
  cekPanggilanBaru();
  setInterval(muatDaftar, 5000);
  setInterval(cekPanggilanBaru, 1500);
})();
</script>
</body>
</html>