<?php
require_once __DIR__ . '/../../includes/auth_guard.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi =$_POST['aksi'] ?? '';

    if ($aksi === 'tunai') {
        $donatur   = trim($_POST['donatur'] ?? '');
        $programId = (int) ($_POST['program_id'] ?? 0);
        $nominal   = (int) ($_POST['nominal'] ?? 0);

        if ($donatur !== '' && $programId > 0 &&$nominal >= 10000) {
            $count = (int)$pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
            $newId = 'DN-2026-' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);

            $stmt =$pdo->prepare("
                INSERT INTO donations (id, user_id, donatur, program_id, metode, nominal, status, tanggal, bukti, catatan)
                VALUES (?, NULL, ?, ?, 'Tunai / Offline', ?, 'Disetujui', CURDATE(), '-', 'Dicatat oleh Admin')
            ");
            $stmt->execute([$newId,$donatur, $programId,$nominal]);

            $pdo->prepare("UPDATE programs SET terkumpul = terkumpul + ? WHERE id = ?")
                ->execute([$nominal,$programId]);

            header('Location: /modules/admin/dashboard.php?msg=' . urlencode("Donasi tunai $newId berhasil disimpan."));
            exit;
        }
    } elseif ($aksi === 'penyaluran') {
        $programId = (int) ($_POST['program_id'] ?? 0);
        $penerima  = trim($_POST['penerima'] ?? '');
        $nominal   = (int) ($_POST['nominal'] ?? 0);

        if ($programId > 0 && $penerima !== '' &&$nominal >= 10000) {
            $count = (int)$pdo->query("SELECT COUNT(*) FROM distributions")->fetchColumn();
            $newId = 'PN-2026-' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);

            $stmt =$pdo->prepare("
                INSERT INTO distributions (id, program_id, penerima, nominal, tanggal, status)
                VALUES (?, ?, ?, ?, CURDATE(), 'Menunggu Verifikasi')
            ");
            $stmt->execute([$newId,$programId, $penerima,$nominal]);
    if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
    $__sessUser = is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : [];
    $__role = (string)($__sessUser['role'] ?? $_SESSION['user_role'] ?? 'admin');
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
            (new AuditLogger($pdo))->log($__uid, $__role, 'CREATE', (string)$newId, ['program_id' => $programId, 'penerima' => $penerima, 'nominal' => $nominal, 'status_awal' => 'Menunggu Verifikasi']);
        } catch (Throwable $__e) {
            error_log('AuditLogger error: ' . $__e->getMessage());
        }
    }

            header('Location: /modules/admin/dashboard.php?msg=' . urlencode("Penyaluran $newId berhasil dicatat."));
            exit;
        }
    } elseif ($aksi === 'program') {
        $nama     = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? 'Pendidikan');
        $target   = (int) ($_POST['target'] ?? 0);

        if ($nama !== '' &&$target >= 100000) {
            $stmt =$pdo->prepare("
                INSERT INTO programs (nama, kategori, target, terkumpul)
                VALUES (?, ?, ?, 0)
            ");
            $stmt->execute([$nama, $kategori,$target]);

            header('Location: /modules/admin/dashboard.php?msg=' . urlencode("Program '$nama' berhasil ditambahkan."));
            exit;
        }
    }
}

$msg =$_GET['msg'] ?? '';
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="card">
  <h2>Dashboard Admin / Staff Yayasan — <?= e($_SESSION['user']['nama']) ?></h2>
  <p style="font-size:0.9rem; color:var(--muted);">Kelola master program, input donasi tunai, dan catat penyaluran bantuan.</p>
</section>

<?php if ($msg): ?>
  <p style="background:#dcfce7; color:#166534; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-size:0.9rem;"><?= e($msg) ?></p>
<?php endif; ?>

<div class="grid">
  <section class="card">
    <h3 style="margin-bottom:8px;">Input Donasi Tunai / Offline</h3>
    <form method="post">
      <input type="hidden" name="aksi" value="tunai">
      <label style="display:block; font-size:0.86rem; font-weight:600;">Nama Donatur</label>
      <input type="text" name="donatur" required placeholder="Bpk. Hendra" style="width:100%; padding:9px; margin:4px 0 8px; border:1px solid #d1d5db; border-radius:6px;">
      <label style="display:block; font-size:0.86rem; font-weight:600;">Program</label>
      <select name="program_id" required style="width:100%; padding:9px; margin:4px 0 8px; border:1px solid #d1d5db; border-radius:6px;">
        <?php foreach ($_SESSION['programs'] as$p): ?>
          <option value="<?= (int) $p['id'] ?>"><?= e($p['nama']) ?></option>
        <?php endforeach; ?>
      </select>
      <label style="display:block; font-size:0.86rem; font-weight:600;">Nominal (Rp)</label>
      <input type="number" name="nominal" min="10000" required value="500000" style="width:100%; padding:9px; margin:4px 0 12px; border:1px solid #d1d5db; border-radius:6px;">
      <button class="btn" type="submit">Simpan Donasi Tunai</button>
    </form>
  </section>

  <section class="card">
    <h3 style="margin-bottom:8px;">Catat Penyaluran Bantuan</h3>
    <form method="post">
      <input type="hidden" name="aksi" value="penyaluran">
      <label style="display:block; font-size:0.86rem; font-weight:600;">Program</label>
      <select name="program_id" required style="width:100%; padding:9px; margin:4px 0 8px; border:1px solid #d1d5db; border-radius:6px;">
        <?php foreach ($_SESSION['programs'] as$p): ?>
          <option value="<?= (int) $p['id'] ?>"><?= e($p['nama']) ?></option>
        <?php endforeach; ?>
      </select>
      <label style="display:block; font-size:0.86rem; font-weight:600;">Penerima Manfaat</label>
      <input type="text" name="penerima" required placeholder="Contoh: 20 Anak Asuh" style="width:100%; padding:9px; margin:4px 0 8px; border:1px solid #d1d5db; border-radius:6px;">
      <label style="display:block; font-size:0.86rem; font-weight:600;">Nominal Penyaluran (Rp)</label>
      <input type="number" name="nominal" min="10000" required value="2000000" style="width:100%; padding:9px; margin:4px 0 12px; border:1px solid #d1d5db; border-radius:6px;">
      <button class="btn" type="submit">Simpan Penyaluran</button>
    </form>
  </section>
</div>

<section class="card">
  <h3 style="margin-bottom:8px;">Tambah Master Program Donasi</h3>
  <form method="post" class="grid" style="align-items:end;">
    <input type="hidden" name="aksi" value="program">
    <div>
      <label style="display:block; font-size:0.86rem; font-weight:600;">Nama Program</label>
      <input type="text" name="nama" required placeholder="Renovasi Asrama Putra" style="width:100%; padding:9px; margin-top:4px; border:1px solid #d1d5db; border-radius:6px;">
    </div>
    <div>
      <label style="display:block; font-size:0.86rem; font-weight:600;">Kategori</label>
      <select name="kategori" style="width:100%; padding:9px; margin-top:4px; border:1px solid #d1d5db; border-radius:6px;">
        <option>Pendidikan</option>
        <option>Santunan Rutin</option>
        <option>Kesehatan</option>
        <option>Operasional Panti</option>
      </select>
    </div>
    <div>
      <label style="display:block; font-size:0.86rem; font-weight:600;">Target Dana (Rp)</label>
      <input type="number" name="target" min="100000" required value="10000000" style="width:100%; padding:9px; margin-top:4px; border:1px solid #d1d5db; border-radius:6px;">
    </div>
    <div>
      <button class="btn" style="width:100%;" type="submit">Tambah Program</button>
    </div>
  </form>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
