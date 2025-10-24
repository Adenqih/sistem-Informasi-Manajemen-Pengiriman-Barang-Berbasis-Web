<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pemesanan Barang - ShipTrack</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 600px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    label {
      font-weight: 600;
    }
    input, select, textarea {
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background: #3498db;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Pemesanan Barang</h2>
    <form action="act_order.php" method="POST">
      <label>Nama Pengirim</label>
      <input type="text" name="pengirim" required>

      <label>Alamat Pengirim</label>
      <textarea name="alamat_pengirim" required></textarea>

      <label>Nama Penerima</label>
      <input type="text" name="penerima" required>

      <label>Alamat Penerima</label>
      <textarea name="alamat_penerima" required></textarea>

      <label>Nama Barang</label>
      <input type="text" name="nama_barang" required>

      <label>Berat Barang (kg)</label>
      <input type="number" name="berat" required min="0.1" step="0.1">

      <label>Jenis Layanan</label>
      <select name="layanan" required>
        <option value="Reguler">Reguler</option>
        <option value="Express">Express</option>
        <option value="Same Day">Same Day</option>
      </select>

      <button type="submit">Pesan Sekarang</button>
    </form>
  </div>
</body>
</html>
