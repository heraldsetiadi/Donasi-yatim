<?php
require_once __DIR__ . '/../../includes/auth_guard.php';
require_role('bendahara');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipe   = $_POST['tipe'] ?? '';
    $id     = $_POST['id'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($tipe === 'donasi' && in_array($status, ['Disetujui', 'Ditolak'], true)) {
        $catatan = trim($_POST['catatan'] ?? '') ?: '-';

        $cek = $pdo->prepare("SELECT program_id, nominal, status FROM donations WHERE id = ?");
        $cek->execute([$id]);
        $row = $cek->fetch();

        if ($row && $row['status'] === 'Menunggu Verifikasi') {
            $pdo->prepare("UPDATE donations SET status = ?, catatan = ? WHERE id = ?")
                ->execute([$status, $catatan, $id]);

            if ($status === 'Disetujui') {
                $pdo->prepare("UPDATE programs SET terkumpul = terkumpul + ? WHERE id = ?")
                    ->execute([$row['nominal'], $row['program_id']]);
            }
        }
        header('Location: /modules/bendahara/dashboard.php?msg=' . urlencode("Status donasi $id diperbarui menjadi $status."));
        exit;
    } elseif ($tipe === 'penyaluran' && $status === 'Terverifikasi') {
        $pdo->prepare("UPDATE distributions SET status = 'Terverifikasi' WHERE id = ?")
            ->execute([$id]);
    $__distId = (string)($id ?? $_POST['id'] ?? '');
    if ($__distId !== '') {
    if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
    $__sessUser = is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : [];
    $__role = (string)($__sessUser['role'] ?? $_SESSION['user_role'] ?? 'bendahara');
    $__uid = (int)($__sessUser['id'] ?? $_SESSION['user_id'] ?? 0);
    if ($__uid <= 0 && !empty($__sessUser['email'])) {
        $__st = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $__st->execute([(string)$__sessUser['email']]);
        $__uid = (int)($__st->fetchColumn() ?: 0);
    }
    if ($__uid <= 0) {
        $__st = $pdo->prepare("SELECT id FROM users WHERE role = ? ORDER BY id ASC LIMIT 1");
        $__st->execute([$__role]);
        $__uid = (int)($__st->fetchColumn() ?: 0);
    }
    if ($__uid <= 0) {
        $__uid = (int)($pdo->query("SELECT id FROM users ORDER BY id ASC LIMIT 1")->fetchColumn() ?: 0);
    }
    if ($__uid > 0) {
        try {
            require_once dirname(__DIR__, 2) . '/AuditLogger.php';
            (new AuditLogger($pdo))->log($__uid, $__role, 'VERIFY', $__distId, ['status_baru' => 'Terverifikasi']);
        } catch (Throwable $__e) {
            error_log('AuditLogger error: ' . $__e->getMessage());
        }
    }
    }

        header('Location: /modules/bendahara/dashboard.php?msg=' . urlencode("Penyaluran $id berhasil diverifikasi."));
        exit;
    }
}

$msg = $_GET['msg'] ?? '';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="card">
  <h2>Dashboard Bendahara — <?= e($_SESSION['user']['nama']) ?></h2>
  <p style="font-size:0.9rem; color:var(--muted);">Verifikasi bukti transfer donatur dan validasi realisasi penyaluran dana yayasan.</p>
</section>

<?php if ($msg): ?>
  <p style="background:#dcfce7; color:#166534; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-size:0.9rem;"><?= e($msg) ?></p>
<?php endif; ?>

<section class="card">
  <h3 style="margin-bottom:10px;">Verifikasi Transaksi Donasi</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Donatur</th><th>Program</th><th>Nominal</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['donations'] as $d):
          $cls = $d['status'] === 'Disetujui' ? 'ok' : ($d['status'] === 'Ditolak' ? 'no' : 'wait');
        ?>
        <tr>
          <td><?= e($d['id']) ?></td>
          <td><?= e($d['donatur']) ?></td>
          <td><?= e($d['program']) ?></td>
          <td><?= rupiah($d['nominal']) ?></td>
          <td><?php if (!empty($d['bukti']) && $d['bukti'] !== 'tidak_ada' && $d['bukti'] !== '-'): ?><a href="../../uploads/bukti/<?= rawurlencode($d['bukti']) ?>" target="_blank" style="color:#0d6efd; text-decoration:underline; font-weight:600;">Lihat Bukti</a><?php else: ?>-<?php endif; ?></td>
          <td><span class="badge <?= $cls ?>" style="<?= $cls === 'no' ? 'background:#fee2e2;color:#991b1b;' : '' ?>"><?= e($d['status']) ?></span></td>
          <td>
            <?php if ($d['status'] === 'Menunggu Verifikasi'): ?>
            <form method="post" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
              <input type="hidden" name="tipe" value="donasi">
              <input type="hidden" name="id" value="<?= e($d['id']) ?>">
              <input type="text" name="catatan" placeholder="Catatan..." style="width:110px; padding:5px 8px; border:1px solid #d1d5db; border-radius:6px;">
              <button class="btn" style="padding:5px 9px; font-size:0.8rem;" name="status" value="Disetujui" type="submit">Setujui</button>
              <button class="btn" style="padding:5px 9px; font-size:0.8rem; background:#dc2626;" name="status" value="Ditolak" type="submit">Tolak</button>
            </form>
            <?php else: ?>
              <small style="color:var(--muted);"><?= e($d['catatan']) ?></small>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="card">
  <h3 style="margin-bottom:10px;">Verifikasi Penyaluran Dana</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Program</th><th>Penerima</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($_SESSION['distributions'] as $pn):
          $cls = $pn['status'] === 'Terverifikasi' ? 'ok' : 'wait';
        ?>
        <tr>
          <td><?= e($pn['id']) ?></td>
          <td><?= e($pn['program']) ?></td>
          <td><?= e($pn['penerima']) ?></td>
          <td><?= rupiah($pn['nominal']) ?></td>
          <td><span class="badge <?= $cls ?>"><?= e($pn['status']) ?></span></td>
          <td>
            <?php if ($pn['status'] === 'Menunggu Verifikasi'): ?>
            <form method="post">
              <input type="hidden" name="tipe" value="penyaluran">
              <input type="hidden" name="id" value="<?= e($pn['id']) ?>">
              <button class="btn" style="padding:5px 9px; font-size:0.8rem;" name="status" value="Terverifikasi" type="submit">Verifikasi</button>
            </form>
            <?php else: ?>
              <small style="color:var(--muted);">Selesai</small>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
