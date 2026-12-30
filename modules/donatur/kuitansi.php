<?php
require_once __DIR__ . '/../../config/app.php';
$id = $_GET['id'] ?? '';
$found = null;
foreach ($_SESSION['donations'] as $d) {
    if ($d['id'] === $id) {
        $found = $d;
        break;
    }
}
$pageTitle = 'Kuitansi Digital';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="card" style="max-width:580px; margin:0 auto;">
  <h2>Kuitansi Donasi Digital</h2>
  <p style="font-size:0.86rem; color:var(--muted); margin-bottom:14px;">Yayasan Keluarga Muslim The Castilla — Bukti Terima Resmi</p>
  <?php if ($found): ?>
    <div class="table-wrap">
      <table style="min-width:0;">
        <tbody>
          <tr><th>No. Transaksi</th><td><?= e($found['id']) ?></td></tr>
          <tr><th>Tanggal</th><td><?= e($found['tanggal']) ?></td></tr>
          <tr><th>Nama Donatur</th><td><?= e($found['donatur']) ?></td></tr>
          <tr><th>Program</th><td><?= e($found['program']) ?></td></tr>
          <tr><th>Metode</th><td><?= e($found['metode']) ?></td></tr>
          <tr><th>Nominal</th><td><strong><?= rupiah($found['nominal']) ?></strong></td></tr>
          <tr><th>Status</th><td><span class="badge ok"><?= e($found['status']) ?></span></td></tr>
        </tbody>
      </table>
    </div>
    <div style="display:flex; gap:8px; margin-top:14px;">
      <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
      <a class="btn" style="background:#fff; color:#0f766e; border:1px solid #0f766e;" href="/modules/donatur/dashboard.php">Kembali</a>
    </div>
  <?php else: ?>
    <p style="background:#fee2e2; color:#991b1b; padding:9px 12px; border-radius:6px;">Kuitansi tidak ditemukan.</p>
  <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
