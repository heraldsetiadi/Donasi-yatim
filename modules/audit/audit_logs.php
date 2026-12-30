<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/AuditLogger.php';

$__u = $_SESSION['user'] ?? null;
$uid = (int)($__u['id'] ?? $_SESSION['user_id'] ?? 0);
$role = (string)($__u['role'] ?? $_SESSION['user_role'] ?? '');
if ($uid <= 0 || !in_array($role, ['admin', 'bendahara', 'pimpinan'], true)) {
    http_response_code(403);
    exit('Akses ditolak.');
}

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=db_donasi_yatim;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$filterAction = trim((string)($_GET['action'] ?? ''));
$filterIp     = trim((string)($_GET['ip'] ?? ''));
$filterDate   = trim((string)($_GET['date'] ?? ''));
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 25;
$offset       = ($page - 1) * $perPage;

$where = [];
$params = [];

if ($filterAction !== '') {
    $where[] = 'l.action = :action';
    $params[':action'] = strtoupper($filterAction);
}
if ($filterIp !== '') {
    $where[] = 'l.ip_address LIKE :ip';
    $params[':ip'] = $filterIp . '%';
}
if ($filterDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterDate)) {
    $where[] = 'DATE(l.occurred_at) = :tgl';
    $params[':tgl'] = $filterDate;
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) AS total FROM donation_usage_logs l $whereSql");
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));

$sql = "SELECT
        l.id,
        l.occurred_at,
        u.nama AS nama_user,
        u.email,
        l.user_role,
        l.action,
        l.distribution_id,
        d.penerima,
        d.nominal,
        d.status AS status_penyaluran,
        l.ip_address,
        l.country_code,
        l.city,
        l.device_type,
        l.os_name,
        l.browser_name,
        l.gps_lat,
        l.gps_lng,
        l.metadata
    FROM donation_usage_logs l
    JOIN users u ON u.id = l.user_id
    LEFT JOIN distributions d ON d.id = l.distribution_id
    $whereSql
    ORDER BY l.occurred_at DESC
    LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();

function e(mixed $v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatWib(string $utcTimestamp): string {
    try {
        $dt = new DateTimeImmutable($utcTimestamp, new DateTimeZone('UTC'));
        return $dt->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('Y-m-d H:i:s');
    } catch (Throwable) {
        return $utcTimestamp;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Audit Log Donasi Yatim</title>
  <style>
    body { font-family: sans-serif; margin: 20px; background: #f8fafc; color: #0f172a; }
    form { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    input, select, button { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
    table { width: 100%; border-collapse: collapse; background: #fff; font-size: 13px; }
    th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; vertical-align: top; }
    th { background: #f1f5f9; }
    .pager { margin-top: 14px; display: flex; gap: 10px; align-items: center; }
  </style>
</head>
<body>
  <h2>Riwayat Penggunaan &amp; Akses Donasi Yatim</h2>

  <form method="get">
    <input type="text" name="action" placeholder="Aksi (VERIFY, CREATE)" value="<?= e($filterAction) ?>">
    <input type="text" name="ip" placeholder="IP Address" value="<?= e($filterIp) ?>">
    <input type="date" name="date" value="<?= e($filterDate) ?>">
    <button type="submit">Filter</button>
    <a href="audit_logs.php">Reset</a>
  </form>

  <table>
    <thead>
      <tr>
        <th>Waktu (WIB)</th>
        <th>User &amp; Role</th>
        <th>Aksi</th>
        <th>Penyaluran</th>
        <th>IP &amp; Lokasi</th>
        <th>Perangkat</th>
        <th>GPS</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$logs): ?>
        <tr><td colspan="7">Belum ada data log.</td></tr>
      <?php else: ?>
        <?php foreach ($logs as $row): ?>
          <tr>
            <td><?= e(formatWib((string)$row['occurred_at'])) ?></td>
            <td>
              <strong><?= e($row['nama_user']) ?></strong><br>
              <small><?= e($row['user_role']) ?> &middot; <?= e($row['email']) ?></small>
            </td>
            <td><?= e($row['action']) ?></td>
            <td>
              <?php if ($row['distribution_id']): ?>
                <strong><?= e($row['distribution_id']) ?></strong><br>
                <small><?= e($row['penerima']) ?> &middot; Rp <?= number_format((int)$row['nominal'], 0, ',', '.') ?></small>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
            <td>
              <?= e($row['ip_address']) ?><br>
              <small><?= e(trim(($row['city'] ?? '') . ' ' . ($row['country_code'] ?? ''))) ?: 'Perkiraan belum diisi' ?></small>
            </td>
            <td><?= e($row['device_type']) ?> / <?= e($row['os_name']) ?> / <?= e($row['browser_name']) ?></td>
            <td>
            <?php if ($row['gps_lat'] !== null && $row['gps_lng'] !== null): ?>
              <?php $__lat = (float)$row['gps_lat']; $__lng = (float)$row['gps_lng']; ?>
              <a href="https://maps.google.com/?q=<?= $__lat ?>,<?= $__lng ?>" target="_blank" rel="noopener">
                <?= e(number_format($__lat, 5)) ?>, <?= e(number_format($__lng, 5)) ?>
              </a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="pager">
    <?php if ($page > 1): ?>
      <a href="?<?= e(http_build_query(array_merge($_GET, ['page' => $page - 1]))) ?>">Sebelumnya</a>
    <?php endif; ?>
    <span>Halaman <?= $page ?> dari <?= $totalPages ?> (Total: <?= $totalRows ?>)</span>
    <?php if ($page < $totalPages): ?>
      <a href="?<?= e(http_build_query(array_merge($_GET, ['page' => $page + 1]))) ?>">Berikutnya</a>
    <?php endif; ?>
  </div>

<div style="margin:12px 0;">
  <button type="button" id="btnAmbilGps">Ambil Lokasi GPS (Log Terakhir)</button>
  <span id="statusGps" style="margin-left:8px;font-size:13px;"></span>
</div>
<script>
document.getElementById('btnAmbilGps')?.addEventListener('click', function () {
  const st = document.getElementById('statusGps');
  if (!navigator.geolocation) {
    st.textContent = 'Browser tidak mendukung Geolocation.';
    return;
  }
  st.textContent = 'Meminta izin GPS...';
  navigator.geolocation.getCurrentPosition(
    async (pos) => {
      const res = await fetch('/audit_gps.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          lat: pos.coords.latitude,
          lng: pos.coords.longitude
        })
      });
      const data = await res.json().catch(() => ({}));
      if (data.ok) {
        st.textContent = `Tersimpan (${pos.coords.latitude.toFixed(6)}, ${pos.coords.longitude.toFixed(6)})`;
        setTimeout(() => location.reload(), 800);
      } else {
        st.textContent = data.error || 'Gagal menyimpan GPS';
      }
    },
    (err) => {
      st.textContent = 'Izin/GPS gagal: ' + err.message;
    },
    {enableHighAccuracy: true, timeout: 10000}
  );
});
</script>
</body>
</html>
