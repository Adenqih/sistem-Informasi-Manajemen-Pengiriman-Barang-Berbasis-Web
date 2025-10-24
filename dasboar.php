<?php
// tracking.php — Halaman utama aplikasi pelacakan pengiriman berbasis web
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Pelacakan Pengiriman</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #2c3e50;
      --secondary: #3498db;
      --success: #2ecc71;
      --light: #ecf0f1;
      --dark: #34495e;
    }

    * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    body { background:#f5f7fa; color:#333; }

    header { background:var(--primary); color:white; padding:1rem 0; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    .container { max-width:1200px; margin:auto; padding:0 20px; }
    .header-content { display:flex; justify-content:space-between; align-items:center; }
    .logo { display:flex; align-items:center; gap:10px; font-size:1.5rem; font-weight:bold; }
    .logo i { color:var(--secondary); }

    .hero { background:linear-gradient(135deg, var(--primary), var(--dark)); color:white; padding:4rem 0; text-align:center; }
    .hero h1 { font-size:2.5rem; margin-bottom:1rem; }
    .tracking-form { max-width:600px; margin:auto; display:flex; gap:10px; }
    .tracking-form input { flex:1; padding:15px; border:none; border-radius:5px; }
    .tracking-form button { background:var(--secondary); color:white; border:none; border-radius:5px; padding:0 25px; cursor:pointer; font-weight:bold; }

    .tracking-results { padding:3rem 0; display:none; }
    .tracking-card { background:white; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); overflow:hidden; }
    .tracking-header { background:var(--primary); color:white; padding:20px; display:flex; justify-content:space-between; align-items:center; }
    .tracking-info { padding:20px; display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; }

    .progress-container { padding:20px; border-top:1px solid #eee; }
    .progress-bar { height:10px; background:#e0e0e0; border-radius:5px; overflow:hidden; }
    .progress { height:100%; background:var(--success); width:0%; transition:width 0.5s ease-in-out; }

    .tracking-history { padding:20px; border-top:1px solid #eee; }
    .history-item { margin-bottom:15px; padding-left:30px; position:relative; }
    .history-dot { width:12px; height:12px; border-radius:50%; background:var(--secondary); position:absolute; left:10px; top:5px; }

    footer { background:var(--dark); color:white; text-align:center; padding:1rem; margin-top:2rem; }
  </style>
</head>
<body>
  <header>
    <div class="container header-content">
      <div class="logo"><i class="fas fa-shipping-fast"></i> <span>Pelacakan Pengiriman</span></div>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>Lacak Paket Anda</h1>
      <p>Masukkan nomor resi untuk melihat status pengiriman secara real-time</p>
      <div class="tracking-form">
        <input type="text" id="tracking-number" placeholder="Masukkan nomor resi (contoh: TRK123456)">
        <button id="track-button">Lacak</button>
      </div>
    </div>
  </section>

  <section class="tracking-results" id="tracking-results">
    <div class="container">
      <div class="tracking-card">
        <div class="tracking-header">
          <h2>Status Pengiriman</h2>
          <div>No. Resi: <span id="result-tracking-number"></span></div>
        </div>

        <div class="tracking-info">
          <div><b>Pengirim:</b> <span id="sender-info"></span></div>
          <div><b>Penerima:</b> <span id="receiver-info"></span></div>
          <div><b>Layanan:</b> <span id="service-type"></span></div>
          <div><b>Estimasi:</b> <span id="estimated-delivery"></span></div>
        </div>

        <div class="progress-container">
          <h3>Progres Pengiriman</h3>
          <div class="progress-bar">
            <div class="progress" id="delivery-progress"></div>
          </div>
        </div>

        <div class="tracking-history">
          <h3>Riwayat Pengiriman</h3>
          <div id="history-list"></div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; <?= date('Y') ?> Aplikasi Pelacakan Pengiriman | Dibuat dengan ❤️ oleh Den Faqih Al Hafidh</p>
  </footer>

  <script>
    const trackButton = document.getElementById('track-button');
    const trackingNumberInput = document.getElementById('tracking-number');
    const trackingResults = document.getElementById('tracking-results');
    const resultTrackingNumber = document.getElementById('result-tracking-number');
    const senderInfo = document.getElementById('sender-info');
    const receiverInfo = document.getElementById('receiver-info');
    const serviceType = document.getElementById('service-type');
    const estimatedDelivery = document.getElementById('estimated-delivery');
    const deliveryProgress = document.getElementById('delivery-progress');
    const historyList = document.getElementById('history-list');

    trackButton.addEventListener('click', trackPackage);
    trackingNumberInput.addEventListener('keypress', e => { if (e.key === 'Enter') trackPackage(); });

    function trackPackage() {
      const trackingNumber = trackingNumberInput.value.trim();
      if (!trackingNumber) { alert('Masukkan nomor resi terlebih dahulu.'); return; }

      fetch(`get_tracking.php?resi=${trackingNumber}`)
        .then(res => res.json())
        .then(result => {
          if (result.status === "success") {
            displayTrackingInfoServer(result.data);
            trackingResults.style.display = 'block';
            trackingResults.scrollIntoView({ behavior: 'smooth' });
          } else {
            alert('Nomor resi tidak ditemukan.');
          }
        })
        .catch(() => alert('Terjadi kesalahan saat mengambil data.'));
    }

    function displayTrackingInfoServer(data) {
      resultTrackingNumber.textContent = data.resi;
      senderInfo.textContent = data.pengirim;
      receiverInfo.textContent = data.penerima;
      serviceType.textContent = data.layanan;
      estimatedDelivery.textContent = data.estimasi;
      deliveryProgress.style.width = `${data.progress}%`;

      historyList.innerHTML = '';
      data.riwayat.forEach(item => {
        const div = document.createElement('div');
        div.className = 'history-item';
        div.innerHTML = `
          <div class="history-dot"></div>
          <div><b>${item.tanggal}</b> — ${item.lokasi}<br><i>${item.status}</i></div>
        `;
        historyList.appendChild(div);
      });
    }
  </script>
</body>
</html>
