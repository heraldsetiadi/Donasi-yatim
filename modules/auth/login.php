<?php
require_once __DIR__ . '/../../config/app.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (isset($USERS[$email]) && (password_verify($pass, $USERS[$email]['pass']) || $USERS[$email]['pass'] === $pass)) {
                    $__uid = (int)($USERS[$email]['id'] ?? 0);
            if ($__uid <= 0 && isset($pdo)) {
                $__st = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $__st->execute([$email]);
                $__uid = (int)($__st->fetchColumn() ?: 0);
            }
            $_SESSION['user'] = [
                'id'    => $__uid,
                'email' => $email,
                'nama'  => $USERS[$email]['nama'],
                'role'  => $USERS[$email]['role']
            ];
        header('Location: /modules/' . $USERS[$email]['role'] . '/dashboard.php');
        exit;
    }
    $error = 'Email atau password tidak sesuai.';
}
require_once __DIR__ . '/../../includes/header.php';
?>
<section class="card" style="max-width:460px; margin:20px auto;">
  <h2 style="margin-bottom:6px;"><?= t('login_title') ?></h2>
  <p style="font-size:0.88rem; color:var(--muted); margin-bottom:12px;"><?= t('login_sub') ?></p>
  <?php if ($error): ?>
    <p style="background:#fee2e2; color:#991b1b; padding:9px 12px; border-radius:6px; margin-bottom:12px; font-size:0.88rem;"><?= e($error) ?></p>
  <?php endif; ?>
  <form method="post">
    <label for="email" style="display:block; font-size:0.86rem; font-weight:600;"><?= t('login_email') ?></label>
    <input id="email" type="email" name="email" required placeholder="donatur@demo.id" style="width:100%; padding:9px; margin:4px 0 10px; border:1px solid #d1d5db; border-radius:6px;">
    <label for="password" style="display:block; font-size:0.86rem; font-weight:600;"><?= t('login_pass') ?></label>
    <input id="password" type="password" name="password" required placeholder="123456" style="width:100%; padding:9px; margin:4px 0 12px; border:1px solid #d1d5db; border-radius:6px;">
    <button class="btn" style="width:100%;" type="submit"><?= t('login_btn') ?></button>
  </form>
  <hr style="margin:16px 0; border:none; border-top:1px solid var(--border);">
  <small style="color:var(--muted); line-height:1.8;">
    <strong><?= t('login_demo_h') ?></strong><br>
    &bull; Donatur: <code>donatur@demo.id</code><br>
    &bull; Admin/Staff: <code>admin@demo.id</code><br>
    &bull; Bendahara: <code>bendahara@demo.id</code><br>
    &bull; Pimpinan: <code>pimpinan@demo.id</code>
  </small>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
