<?php
include 'conec.php';

// Generate nomor resi otomatis (contoh: TRK + timestamp)
$resi = 'TRK' . strtoupper(substr(md5(time()), 0, 9));

$pengirim = $_POST['pengirim'];
$alamat_pengirim = $_POST['alamat_pengirim'];
$penerima = $_POST['penerima'];
$alamat_penerima = $_POST['alamat_penerima'];
$nama_barang = $_POST['nama_barang'];
$berat = $_POST['berat'];
$layanan = $_POST['layanan'];
$tanggal_pesan = date('Y-m-d H:i:s');

// Estimasi pengiriman (contoh sederhana)
$estimasi = date('Y-m-d', strtotime('+3 days'));

$sql = "INSERT INTO pemesanan (nomor_resi, pengirim, alamat_pengirim, penerima, alamat_penerima, nama_barang, berat, layanan, tanggal_pesan, estimasi_pengiriman, status)
        VALUES ('$resi', '$pengirim', '$alamat_pengirim', '$penerima', '$alamat_penerima', '$nama_barang', '$berat', '$layanan', '$tanggal_pesan', '$estimasi', 'Diterima')";

if ($conn->query($sql) === TRUE) {
    echo "
    <script>
      alert('Pemesanan berhasil! Nomor Resi Anda: $resi');
      window.location.href = 'dasboar.php';
    </script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
