<?php
include 'conec.php';

// Proses tambah pengiriman
if (isset($_POST['tambah_pengiriman'])) {
  $resi = $_POST['nomor_resi'];
  $pengirim = $_POST['pengirim'];
  $penerima = $_POST['penerima'];
  $layanan = $_POST['layanan'];
  $estimasi = $_POST['estimasi_tiba'];
  $progress = $_POST['progress'];

  $sql = "INSERT INTO pengiriman (nomor_resi, pengirim, penerima, layanan, estimasi_tiba, progress)
          VALUES ('$resi', '$pengirim', '$penerima', '$layanan', '$estimasi', '$progress')";
  $conn->query($sql);
}

// Proses tambah riwayat
if (isset($_POST['tambah_riwayat'])) {
  $resi = $_POST['resi_riwayat'];
  $tanggal = $_POST['tanggal'];
  $lokasi = $_POST['lokasi'];
  $status = $_POST['status'];

  $sql = "INSERT INTO riwayat_pengiriman (nomor_resi, tanggal, lokasi, status)
          VALUES ('$resi', '$tanggal', '$lokasi', '$status')";
  $conn->query($sql);
}

// Ambil semua data pengiriman
$pengiriman = $conn->query("SELECT * FROM pengiriman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Pelacakan Pengiriman</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 0;
    }
    header {
      background: #2c3e50;
      color: white;
      padding: 1rem;
      text-align: center;
      font-size: 1.5rem;
      font-weight: bold;
    }
    .container {
      max-width: 1000px;
      margin: 2rem auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 {
      color: #2c3e50;
      border-bottom: 2px solid #3498db;
      padding-bottom: 5px;
    }
    form {
      display: grid;
      gap: 10px;
      margin-bottom: 30px;
    }
    input, select, button {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }
    button {
      background: #3498db;
      color: white;
      font-weight: bold;
      cursor: pointer;
      border: none;
    }
    button:hover { background: #2980b9; }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th { background: #3498db; color: white; }
    tr:nth-child(even) { background: #f9f9f9; }

    .btn-track {
      background: #2ecc71;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <header>📦 Panel Admin - Pelacakan Pengiriman</header>

  <div class="container">
    <h2>Tambah Data Pengiriman</h2>
    <form method="POST">
      <input type="text" name="nomor_resi" placeholder="Nomor Resi (contoh: TRK999999)" required>
      <input type="text" name="pengirim" placeholder="Nama/Alamat Pengirim" required>
      <input type="text" name="penerima" placeholder="Nama/Alamat Penerima" required>
      <input type="text" name="layanan" placeholder="Jenis Layanan (Reguler, Express, dll)" required>
      <input type="text" name="estimasi_tiba" placeholder="Estimasi Tiba (contoh: 30 Okt 2025)" required>
      <input type="number" name="progress" placeholder="Progres (%)" min="0" max="100" required>
      <button type="submit" name="tambah_pengiriman">Tambah Pengiriman</button>
    </form>

    <h2>Tambah Riwayat Pengiriman</h2>
    <form method="POST">
      <input type="text" name="resi_riwayat" placeholder="Nomor Resi" required>
      <input type="text" name="tanggal" placeholder="Tanggal & Waktu (contoh: 25 Okt 2025 14:00)" required>
      <input type="text" name="lokasi" placeholder="Lokasi (contoh: Gudang Surabaya)" required>
      <input type="text" name="status" placeholder="Status (contoh: Sedang dikirim ke penerima)" required>
      <button type="submit" name="tambah_riwayat">Tambah Riwayat</button>
    </form>

    <h2>Daftar Semua Pengiriman</h2>
    <table>
      <tr>
        <th>No</th>
        <th>Nomor Resi</th>
        <th>Pengirim</th>
        <th>Penerima</th>
        <th>Layanan</th>
        <th>Progress</th>
        <th>Aksi</th>
      </tr>
      <?php
      $no = 1;
      while ($row = $pengiriman->fetch_assoc()):
      ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nomor_resi']; ?></td>
        <td><?= $row['pengirim']; ?></td>
        <td><?= $row['penerima']; ?></td>
        <td><?= $row['layanan']; ?></td>
        <td><?= $row['progress']; ?>%</td>
        <td><a href="tracking.php?resi=<?= $row['nomor_resi']; ?>" target="_blank" class="btn-track">Lihat</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
