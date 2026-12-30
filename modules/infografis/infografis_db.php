<?php
$host = '127.0.0.1';
$db   = 'db_donasi_yatim';
$user = 'root';$pass = '';

$mysqli = @new mysqli($host,$user, $pass,$db);
if ($mysqli->connect_errno) {
    die('Gagal koneksi DB: ' . htmlspecialchars($mysqli->connect_error));
}
$mysqli->set_charset('utf8mb4');

$programs = [];
$resProg =$mysqli->query("SELECT id, nama, kategori, target, terkumpul FROM programs ORDER BY id ASC");
while ($row =$resProg->fetch_assoc()) {
    $programs[] =$row;
}

$resDon =$mysqli->query("SELECT COUNT(*) AS jml, COALESCE(SUM(nominal), 0) AS total FROM donations");
$donStats =$resDon->fetch_assoc();

$resDist =$mysqli->query("SELECT COUNT(*) AS jml, COALESCE(SUM(nominal), 0) AS total FROM distributions");
$distStats =$resDist->fetch_assoc();

$bulanan = array_fill(1, 12, 0);
$resMonth =$mysqli->query("
    SELECT MONTH(tanggal) AS bln, COALESCE(SUM(nominal), 0) AS total
    FROM donations
    GROUP BY MONTH(tanggal)
");
while ($row =$resMonth->fetch_assoc()) {
    $bln = (int)$row['bln'];
    if ($bln >= 1 && $bln <= 12) {$bulanan[$bln] = (int)$row['total'];
    }
}

$labelsProgram = array_map(fn($p) =>$p['nama'], $programs);$dataTerkumpul = array_map(fn($p) => (int)$p['terkumpul'], $programs);$labelsBulan   = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$dataBulan     = array_values($bulanan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Infografis Donasi (Database)</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: system-ui, sans-serif; background: #f5f6f8; margin: 0; padding: 16px; color: #1f2937; }
    .wrap { max-width: 820px; margin: 0 auto; }
    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 16px; }
    .card { background: #fff; border-radius: 12px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
    .label { font-size: 13px; color: #6b7280; }
    .val { font-size: 22px; font-weight: 700; margin-top: 6px; }
    .chart-box { background: #fff; border-radius: 12px; padding: 16px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
    canvas { max-height: 320px; }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Infografis Donasi (Live DB)</h1>
    <div class="cards">
      <div class="card">
        <div class="label">Total Donasi (<?= (int)$donStats['jml'] ?> transaksi)</div>
        <div class="val">Rp <?= number_format((int)$donStats['total'], 0, ',', '.') ?></div>
      </div>
      <div class="card">
        <div class="label">Total Penyaluran (<?= (int)$distStats['jml'] ?> transaksi)</div>
        <div class="val">Rp <?= number_format((int)$distStats['total'], 0, ',', '.') ?></div>
      </div>
    </div>
    <div class="chart-box">
      <h3>Terkumpul per Program</h3>
      <canvas id="chartProgram"></canvas>
    </div>
    <div class="chart-box">
      <h3>Donasi per Bulan (Rp)</h3>
      <canvas id="chartBulan"></canvas>
    </div>
  </div>
  <script>
    new Chart(document.getElementById('chartProgram'), {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($labelsProgram, JSON_UNESCAPED_UNICODE) ?>,
        datasets: [{ data: <?= json_encode($dataTerkumpul) ?>, backgroundColor: ['#2563eb', '#ef4444', '#f59e0b', '#16a34a', '#8b5cf6'] }]
      }
    });
    new Chart(document.getElementById('chartBulan'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($labelsBulan) ?>,
        datasets: [{ label: 'Nominal Donasi (Rp)', data: <?= json_encode($dataBulan) ?>, backgroundColor: '#ef4444' }]
      },
      options: { scales: { y: { beginAtZero: true } } }
    });
  </script>
</body>
</html>
