<?php
require_once __DIR__ . '/../../includes/auth_guard.php';
require_role('admin');

$error = '';
$success = '';
$roles = ['donatur', 'admin', 'bendahara', 'pimpinan'];
$currentEmail = $_SESSION['user']['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'donatur';
        $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';

        if ($nama === '' || $email === '' || $password === '') {
            $error = 'Nama, email, dan password wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif (!in_array($role, $roles, true)) {
            $error = 'Role tidak valid.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO users (nama, email, password, role, status) VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT), $role, $status]);
                $success = 'User baru berhasil ditambahkan.';
            } catch (PDOException $ex) {
                $error = 'Gagal menambah user (kemungkinan email sudah terdaftar).';
            }
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'donatur';
        $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
        $password = $_POST['password'] ?? '';

        if ($id <= 0 || $nama === '' || $email === '') {
            $error = 'Data user tidak lengkap.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } elseif (!in_array($role, $roles, true)) {
            $error = 'Role tidak valid.';
        } else {
            try {
                if ($password !== '') {
                    $stmt = $pdo->prepare(
                        "UPDATE users SET nama = ?, email = ?, role = ?, status = ?, password = ? WHERE id = ?"
                    );
                    $stmt->execute([$nama, $email, $role, $status, password_hash($password, PASSWORD_DEFAULT), $id]);
                } else {
                    $stmt = $pdo->prepare(
                        "UPDATE users SET nama = ?, email = ?, role = ?, status = ? WHERE id = ?"
                    );
                    $stmt->execute([$nama, $email, $role, $status, $id]);
                }
                $success = 'Data user berhasil diperbarui.';
            } catch (PDOException $ex) {
                $error = 'Gagal memperbarui user (email mungkin sudah digunakan).';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmtCheck = $pdo->prepare("SELECT email FROM users WHERE id = ?");
        $stmtCheck->execute([$id]);
        $target = $stmtCheck->fetch();

        if (!$target) {
            $error = 'User tidak ditemukan.';
        } elseif ($target['email'] === $currentEmail) {
            $error = 'Tidak bisa menghapus akun admin yang sedang digunakan.';
        } else {
            $stmtDel = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmtDel->execute([$id]);
            $success = 'User berhasil dihapus.';
        }
    }
}

$editUser = null;
if (isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT id, nama, email, role, status FROM users WHERE id = ?");
    $stmtEdit->execute([(int)$_GET['edit']]);
    $editUser = $stmtEdit->fetch();
}

$usersList = $pdo->query(
    "SELECT id, nama, email, role, status, created_at FROM users ORDER BY id DESC"
)->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<style>
  .um-wrap { max-width: 1000px; margin: 20px auto; padding: 0 16px; font-family: sans-serif; }
  .um-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px; margin-bottom: 20px; }
  .um-alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
  .um-ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .um-err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
  .um-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; }
  .um-field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #374151; }
  .um-field input, .um-field select { width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
  .um-btn { padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-block; }
  .um-btn-primary { background: #0f766e; color: #fff; }
  .um-btn-secondary { background: #e5e7eb; color: #111827; }
  .um-btn-danger { background: #dc2626; color: #fff; }
  .um-table-wrap { overflow-x: auto; }
  .um-table { width: 100%; border-collapse: collapse; font-size: 14px; }
  .um-table th, .um-table td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
  .um-table th { background: #f9fafb; color: #374151; }
  .um-badge { padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
  .um-aktif { background: #d1fae5; color: #065f46; }
  .um-nonaktif { background: #fee2e2; color: #991b1b; }
</style>

<div class="um-wrap">
  <h2>Manajemen User</h2>

  <?php if ($success): ?>
    <div class="um-alert um-ok"><?= e($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="um-alert um-err"><?= e($error) ?></div>
  <?php endif; ?>

  <div class="um-card">
    <h3 style="margin-top:0;"><?= $editUser ? 'Edit User' : 'Tambah User Baru' ?></h3>
    <form method="post" action="users.php">
      <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
      <?php if ($editUser): ?>
        <input type="hidden" name="id" value="<?= (int)$editUser['id'] ?>">
      <?php endif; ?>

      <div class="um-grid">
        <div class="um-field">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" required value="<?= e($editUser['nama'] ?? '') ?>">
        </div>
        <div class="um-field">
          <label>Email</label>
          <input type="email" name="email" required value="<?= e($editUser['email'] ?? '') ?>">
        </div>
        <div class="um-field">
          <label>Password <?= $editUser ? '(kosongkan jika tidak diubah)' : '' ?></label>
          <input type="password" name="password" <?= $editUser ? '' : 'required' ?> placeholder="<?= $editUser ? 'Opsional' : 'Minimal 6 karakter' ?>">
        </div>
        <div class="um-field">
          <label>Role</label>
          <select name="role">
            <?php foreach ($roles as $r): ?>
              <option value="<?= e($r) ?>" <?= ($editUser['role'] ?? 'donatur') === $r ? 'selected' : '' ?>>
                <?= ucfirst(e($r)) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="um-field">
          <label>Status</label>
          <select name="status">
            <option value="aktif" <?= ($editUser['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif" <?= ($editUser['status'] ?? 'aktif') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
          </select>
        </div>
      </div>

      <div style="margin-top:14px; display:flex; gap:8px;">
        <button type="submit" class="um-btn um-btn-primary"><?= $editUser ? 'Simpan Perubahan' : 'Tambah User' ?></button>
        <?php if ($editUser): ?>
          <a href="users.php" class="um-btn um-btn-secondary">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="um-card">
    <h3 style="margin-top:0;">Daftar Pengguna</h3>
    <div class="um-table-wrap">
      <table class="um-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usersList as $row): ?>
            <tr>
              <td><?= (int)$row['id'] ?></td>
              <td><?= e($row['nama']) ?></td>
              <td><?= e($row['email']) ?></td>
              <td><?= ucfirst(e($row['role'])) ?></td>
              <td>
                <span class="um-badge <?= $row['status'] === 'aktif' ? 'um-aktif' : 'um-nonaktif' ?>">
                  <?= ucfirst(e($row['status'])) ?>
                </span>
              </td>
              <td style="white-space:nowrap;">
                <a href="users.php?edit=<?= (int)$row['id'] ?>" class="um-btn um-btn-secondary">Edit</a>
                <?php if ($row['email'] !== $currentEmail): ?>
                  <form method="post" action="users.php" style="display:inline;" onsubmit="return confirm('Hapus user ini?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <button type="submit" class="um-btn um-btn-danger">Hapus</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
