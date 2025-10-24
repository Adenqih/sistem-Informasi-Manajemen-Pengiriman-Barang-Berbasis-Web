<?php
header('Content-Type: application/json');
include 'conec.php';

if (!isset($_GET['resi']) || empty($_GET['resi'])) {
  echo json_encode(["status" => "error", "message" => "Nomor resi tidak diberikan."]);
  exit;
}

$resi = mysqli_real_escape_string($conn, $_GET['resi']);

$query = "SELECT * FROM pengiriman WHERE nomor_resi = '$resi'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
  $row = $result->fetch_assoc();

  $historyQuery = "SELECT * FROM riwayat_pengiriman WHERE nomor_resi = '$resi' ORDER BY tanggal DESC";
  $historyResult = $conn->query($historyQuery);

  $riwayat = [];
  if ($historyResult && $historyResult->num_rows > 0) {
    while ($r = $historyResult->fetch_assoc()) {
      $riwayat[] = [
        "tanggal" => $r['tanggal'],
        "lokasi" => $r['lokasi'],
        "status" => $r['status']
      ];
    }
  }

  echo json_encode([
    "status" => "success",
    "data" => [
      "resi" => $row['nomor_resi'],
      "pengirim" => $row['pengirim'],
      "penerima" => $row['penerima'],
      "layanan" => $row['layanan'],
      "estimasi" => $row['estimasi_tiba'],
      "progress" => intval($row['progress']),
      "riwayat" => $riwayat
    ]
  ]);
} else {
  echo json_encode(["status" => "error", "message" => "Nomor resi tidak ditemukan."]);
}
?>
