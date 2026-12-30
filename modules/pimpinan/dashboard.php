<?php
require_once __DIR__ . '/../../includes/auth_guard.php';
require_role('pimpinan');

$masuk  = array_sum(array_map(fn($d) => $d['status'] === 'Disetujui' ? $d['nominal'] : 0, $_SESSION['donations']));
$keluar = array_sum(array_column($_SESSION['distributions'], 'nominal'));
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div>
      <h2>Dashboard Pimpinan Yayasan</h2>
      <p style="font-size:0.9rem; color:var(--muted);">Ringkasan arus kas penerimaan dan penyaluran donasi siap cetak.</p>
    </div>
    <button class="btn" onclick="window.print()">Cetak Laporan</button>
  </div>
  <div class="grid" style="margin-top:14px;">
    <div class="stat"><small>Penerimaan Terverifikasi</small><strong><?= rupiah($masuk) ?></strong></div>
    <div class="stat"><small>Total Penyaluran</small><strong><?= rupiah($keluar) ?></strong></div>
    <div class="stat"><small>Saldo Bersih Transaksi</small><strong><?= rupiah($masuk - $keluar) ?></strong></div>
  </div>
</section>

<section class="card">
  <h3 style="margin-bottom:10px;">Laporan Transaksi Donasi</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Tanggal</th><th>Donatur</th><th>Program</th><th>Nominal</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['donations'] as $d):
          $cls = $d['status'] === 'Disetujui' ? 'ok' : ($d['status'] === 'Ditolak' ? 'no' : 'wait');
        ?>
        <tr>
          <td><?= e($d['id']) ?></td>
          <td><?= e($d['tanggal']) ?></td>
          <td><?= e($d['donatur']) ?></td>
          <td><?= e($d['program']) ?></td>
          <td><?= rupiah($d['nominal']) ?></td>
          <td><span class="badge <?= $cls ?>" style="<?= $cls === 'no' ? 'background:#fee2e2;color:#991b1b;' : '' ?>"><?= e($d['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
