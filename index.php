<?php
require_once __DIR__ . '/includes/header.php';
$baseProgram    = array_sum(array_column($_SESSION['programs'], 'terkumpul'));
$totalTerkumpul = array_sum(array_map(fn($d) => $d['status'] === 'Disetujui' ? $d['nominal'] : 0, $_SESSION['donations']));
$totalSalur     = array_sum(array_column($_SESSION['distributions'], 'nominal'));
$saldo          = $baseProgram - $totalSalur;

$imgBase = 'assets/img/';
$imgDir  = __DIR__ . '/' . $imgBase;
$exclude = ['qris.png', 'img_022.gif'];
$allImgs = [];
if (is_dir($imgDir)) {
  foreach (scandir($imgDir) as $f) {
    if ($f === '.' || $f === '..' || in_array(strtolower($f), $exclude, true)) continue;
    if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp'], true)) {
      $allImgs[] = $imgBase . $f;
    }
  }
}
$heroImg = $allImgs[0] ?? '';
$ctaImg  = $allImgs[1] ?? $heroImg;
?>
<style>
.hero-flex,.cta-doa{display:flex;flex-wrap:wrap;align-items:center;gap:16px;justify-content:space-between}
.hero-text,.cta-doa-body{flex:1 1 260px}
.hero-media{flex:0 1 240px;margin:0 auto;text-align:center}
.hero-media img,.cta-doa img{width:100%;max-width:260px;border-radius:10px;object-fit:cover;display:block;margin:0 auto}
.program-thumb{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:8px;margin-bottom:10px;display:block;background:#eef6f4}
.gallery-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px}
.gallery-item{border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;background:#fff;margin:0}
.gallery-item img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
.gallery-caption{padding:8px 10px;font-size:.8rem;color:var(--muted,#64748b);word-break:break-all}
</style>
<section class="hero"><div class="hero-flex">
  <div class="hero-text">
    <h1><?= t('hero_title') ?></h1>
    <p><?= t('hero_desc') ?></p>
    <a class="btn" href="#program" style="margin-top:10px;display:inline-block;background:#fff;color:var(--primary,#0f766e);"><?= t('hero_cta') ?></a>
  </div>
  <?php if ($heroImg): ?><div class="hero-media"><img src="<?= e($heroImg) ?>" alt="YKMTC"></div><?php endif; ?>
</div></section>
<section class="card"><div class="grid">
  <div class="stat"><small><?= t('total_fund') ?></small><strong><?= rupiah($baseProgram) ?></strong></div>
  <div class="stat"><small><?= t('stat_verified') ?></small><strong><?= rupiah($totalTerkumpul) ?></strong></div>
  <div class="stat"><small><?= t('stat_disbursed') ?></small><strong><?= rupiah($totalSalur) ?></strong></div>
  <div class="stat"><small><?= t('stat_balance') ?></small><strong><?= rupiah($saldo) ?></strong></div>
</div></section>
<section class="card" id="program"><h2 style="margin-bottom:10px;"><?= t('sec_prog_aktif') ?></h2><div class="grid">
  <?php foreach ($_SESSION['programs'] as $i => $p):
    $persen = $p['target'] > 0 ? min(100, round(($p['terkumpul'] / $p['target']) * 100)) : 0;
    $foto   = $allImgs[$i % max(1, count($allImgs))] ?? '';
  ?>
  <article class="card" style="margin-bottom:0;">
    <?php if ($foto): ?><img class="program-thumb" src="<?= e($foto) ?>" alt="<?= e(t_val($p['nama'])) ?>" loading="lazy"><?php endif; ?>
    <small style="color:var(--primary);font-weight:600;"><?= e(t_val($p['kategori'])) ?></small>
    <h3 style="margin:4px 0;"><?= e(t_val($p['nama'])) ?></h3>
    <div class="progress"><span style="width:<?= $persen ?>%"></span></div>
    <p style="font-size:.86rem;color:var(--muted);margin-bottom:10px;"><strong><?= rupiah($p['terkumpul']) ?></strong> <?= t('prog_of') ?> <?= rupiah($p['target']) ?> (<?= $persen ?>%)</p>
    <a class="btn" style="width:100%;text-align:center;" href="/modules/donatur/donasi.php?program=<?= urlencode(t_val($p['nama'])) ?>"><?= t('btn_donate_now') ?></a>
  </article>
  <?php endforeach; ?>
</div></section>
<?php if ($allImgs): ?>
<section class="card" id="galeri">
  <h2 style="margin-bottom:6px;">Galeri Kegiatan & Dokumentasi Penyaluran</h2>
  <div class="gallery-grid">
    <?php foreach ($allImgs as $idx => $src): ?>
    <figure class="gallery-item"><img src="<?= e($src) ?>" alt="Dokumentasi <?= $idx+1 ?>" loading="lazy"></figure>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="impact-dark-card" id="kalkulator-dampak">
  <span class="impact-badge"><?= t('sim_badge') ?></span>
  <h2 style="color:#FFFFFF;margin-bottom:0.35rem;"><?= t('sim_title') ?></h2>
  <p style="color:#D1FAE5;font-size:0.9rem;margin-top:0;"><?= t('sim_desc') ?></p>
  <div style="display:flex;justify-content:space-between;align-items:center;gap:0.75rem;flex-wrap:wrap;">
    <strong id="impactLabel" style="font-size:1.5rem;color:#FBBF24;">Rp 250.000</strong>
    <div style="display:flex;gap:0.4rem;">
      <button type="button" class="curr-btn active" data-curr="IDR" onclick="toggleCurrency('IDR')" style="padding:0.3rem 0.7rem;border-radius:999px;border:1px solid #FBBF24;background:#FBBF24;color:#0F172A;font-weight:700;cursor:pointer;">IDR</button>
      <button type="button" class="curr-btn" data-curr="USD" onclick="toggleCurrency('USD')" style="padding:0.3rem 0.7rem;border-radius:999px;border:1px solid rgba(255,255,255,0.35);background:transparent;color:#FFFFFF;font-weight:700;cursor:pointer;">USD</button>
    </div>
  </div>
  <input id="impactAmount" class="impact-slider" type="range" min="25000" max="5000000" step="25000" value="250000" oninput="document.getElementById('impactLabel').textContent='Rp '+Number(this.value).toLocaleString('id-ID'); hitungDampak();">
  <div id="impactResult" class="impact-result-box"></div>
</section>

<section class="card" id="alokasi-dana">
  <h2 style="margin-bottom:0.9rem;"><?= t('alloc_title') ?></h2>
  <div class="donut-wrap">
    <div class="donut-chart">
      <div class="donut-hole">
        <strong>88%</strong>
        <span><?= t('alloc_prog') ?></span>
      </div>
    </div>
    <div style="flex:1;min-width:220px;display:flex;flex-direction:column;gap:0.65rem;">
      <div style="display:flex;justify-content:space-between;padding:0.6rem 0.85rem;border-radius:10px;background:#F0FDF4;border-left:4px solid #065F46;">
        <span><?= t('alloc_b1') ?></span><strong>88%</strong>
      </div>
      <div style="display:flex;justify-content:space-between;padding:0.6rem 0.85rem;border-radius:10px;background:#FFFBEB;border-left:4px solid #D97706;">
        <span><?= t('alloc_b2') ?></span><strong>7%</strong>
      </div>
      <div style="display:flex;justify-content:space-between;padding:0.6rem 0.85rem;border-radius:10px;background:#F1F5F9;border-left:4px solid #94A3B8;">
        <span>Operasional &amp; Infrastruktur Sistem</span><strong>5%</strong>
      </div>
    </div>
  </div>
</section>

<section class="card" id="transparansi"><h2 style="margin-bottom:10px;"><?= t('sec_transp') ?></h2><div class="table-wrap"><table>
<?php
$langAktif = strtolower((string)($_SESSION['lang'] ?? ($_GET['lang'] ?? ($GLOBALS['lang'] ?? 'id'))));
if (!in_array($langAktif, ['id', 'en', 'ar'], true)) {
    $langAktif = 'id';
}
$lblMap = [
    'id' => [
        'id' => 'ID',
        'jenis' => 'Jenis',
        'ket' => 'Donatur / Penerima',
        'nominal' => 'Nominal',
        'tanggal' => 'Tanggal',
        'status' => 'Status',
        'donasi_masuk' => 'Donasi Masuk',
        'penyaluran' => 'Penyaluran',
        'terverifikasi' => 'Terverifikasi Bendahara',
        'menunggu' => 'Menunggu Verifikasi',
        'hamba_allah' => 'Hamba Allah',
    ],
    'en' => [
        'id' => 'ID',
        'jenis' => 'Type',
        'ket' => 'Donor / Recipient',
        'nominal' => 'Amount',
        'tanggal' => 'Date',
        'status' => 'Status',
        'donasi_masuk' => 'Incoming Donation',
        'penyaluran' => 'Distribution',
        'terverifikasi' => 'Verified by Treasurer',
        'menunggu' => 'Pending Verification',
        'hamba_allah' => 'Anonymous Donor',
    ],
    'ar' => [
        'id' => 'المعرف',
        'jenis' => 'النوع',
        'ket' => 'المتبرع / المستفيد',
        'nominal' => 'المبلغ',
        'tanggal' => 'التاريخ',
        'status' => 'الحالة',
        'donasi_masuk' => 'تبرع وارد',
        'penyaluran' => 'توزيع',
        'terverifikasi' => 'معتمد من أمين الصندوق',
        'menunggu' => 'بانتظار التحقق',
        'hamba_allah' => 'فاعل خير',
    ],
];
$lbl = $lblMap[$langAktif];
?>
<thead><tr><th><?= $lbl['id'] ?></th><th><?= $lbl['jenis'] ?></th><th><?= $lbl['ket'] ?></th><th><?= $lbl['nominal'] ?></th><th><?= $lbl['tanggal'] ?></th><th><?= $lbl['status'] ?></th></tr></thead>
<tbody>
<?php
$rekap = [];
foreach (($_SESSION['donations'] ?? []) as $dn) {
    if (($dn['status'] ?? '') === 'Disetujui') {
        $namaDonatur = trim((string)($dn['donatur'] ?? ''));
        if ($namaDonatur === '' || strcasecmp($namaDonatur, 'Hamba Allah') === 0) {
            $namaDonatur = $lbl['hamba_allah'];
        }
        $rekap[] = [
            'id' => $dn['id'] ?? '',
            'jenis' => $lbl['donasi_masuk'],
            'ket' => $namaDonatur,
            'nominal' => $dn['nominal'] ?? 0,
            'tanggal' => $dn['tanggal'] ?? '',
            'status' => $lbl['terverifikasi'],
            'cls' => 'ok',
        ];
    }
}
foreach (($_SESSION['distributions'] ?? []) as $pn) {
    $ok = ($pn['status'] ?? '') === 'Terverifikasi';
    $rekap[] = [
        'id' => $pn['id'] ?? '',
        'jenis' => $lbl['penyaluran'],
        'ket' => $pn['penerima'] ?? '',
        'nominal' => $pn['nominal'] ?? 0,
        'tanggal' => $pn['tanggal'] ?? '',
        'status' => $ok ? $lbl['terverifikasi'] : $lbl['menunggu'],
        'cls' => $ok ? 'ok' : 'wait',
    ];
}
usort($rekap, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));
foreach ($rekap as $row):
?>
<tr><td style="white-space:nowrap"><?= e($row['id']) ?></td><td><?= e($row['jenis']) ?><div style="margin-top:4px"><span class="badge <?= $row['cls'] ?>" style="font-size:11px;white-space:nowrap"><?= e($row['status']) ?></span></div></td><td><?= e($row['ket']) ?></td><td style="white-space:nowrap"><?= rupiah($row['nominal']) ?></td><td style="white-space:nowrap"><?= e($row['tanggal']) ?></td><td style="white-space:nowrap"><span class="badge <?= $row['cls'] ?>"><?= e($row['status']) ?></span></td></tr>
<?php endforeach; ?>
</tbody>
</table></div></section>
<section class="card"><div class="cta-doa">
  <?php if ($ctaImg): ?><img src="<?= e($ctaImg) ?>" alt="Doa santri" loading="lazy"><?php endif; ?>
  <div class="cta-doa-body">
    <h2 style="margin-bottom:6px;">Bersama Menebar Manfaat untuk Yatim</h2>
    <p style="font-size:.9rem;color:var(--muted);margin-bottom:12px;">Setiap amanah donasi diverifikasi Bendahara dan dilaporkan secara terbuka.</p>
    <a class="btn" href="/modules/donatur/donasi.php"><?= t('btn_channel') ?></a>
  </div>
</div></section>
<?php require_once __DIR__ . '/profil_yayasan.php'; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
