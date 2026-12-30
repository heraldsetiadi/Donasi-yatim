<?php
require_once __DIR__ . '/../../includes/auth_guard.php';
require_role('donatur');
$pageTitle = 'Dashboard Donatur';
require_once __DIR__ . '/../../includes/header.php';
?>
<nav style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
  <a class="btn" href="/modules/donatur/dashboard.php">Riwayat Donasi</a>
  <a class="btn" style="background:#fff; color:#0f766e; border:1px solid #0f766e;" href="/modules/donatur/donasi.php">+ Kirim Donasi Baru</a>
</nav>

<section class="card">
  <h2>Halo, <?= e($_SESSION['user']['nama']) ?></h2>
  <p style="font-size:0.9rem; color:var(--muted);">Pantau status verifikasi bukti transfer dan cetak kuitansi digital donasi yang sudah disetujui.</p>
</section>

<section class="card">
  <h3 style="margin-bottom:10px;">Riwayat Transaksi Donasi</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Program</th>
          <th>Metode</th>
          <th>Nominal</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Kuitansi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['donations'] as $d):
          $cls = $d['status'] === 'Disetujui' ? 'ok' : ($d['status'] === 'Ditolak' ? 'no' : 'wait');
        ?>
        <tr>
          <td><?= e($d['id']) ?></td>
          <td><?= e($d['program']) ?></td>
          <td><?= e($d['metode']) ?></td>
          <td><?= rupiah($d['nominal']) ?></td>
          <td><?= e($d['tanggal']) ?></td>
          <td><span class="badge <?= $cls ?>" style="<?= $cls === 'no' ? 'background:#fee2e2;color:#991b1b;' : '' ?>"><?= e($d['status']) ?></span></td>
          <td>
            <?php if ($d['status'] === 'Disetujui'): ?>
              <a class="btn" style="padding:4px 9px; font-size:0.8rem;" href="/modules/donatur/kuitansi.php?id=<?= urlencode($d['id']) ?>">Lihat/Cetak</a>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
