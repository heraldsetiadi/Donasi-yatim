<?php
$dataFile = __DIR__ . '/data.json';
if (!file_exists($dataFile)) return;
$yd = json_decode(file_get_contents($dataFile), true);
if (!$yd) return;

$esc = fn($v) => function_exists('e') ? e($v) : htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$y = $yd['yayasan'] ?? [];
$a = $y['alamat'] ?? [];
$rek = $y['rekening_resmi'] ?? [];
$legal = $y['legalitas'] ?? [];
$org = $yd['struktur_organisasi'] ?? [];
$anak = $yd['anak_asuh'] ?? [];
?>
<section id="profil-yayasan" class="card">
  <h2 style="margin-bottom:8px;">Profil &amp; Legalitas Yayasan</h2>
  <?php if ($y): ?>
  <p style="font-size:.9rem;margin-bottom:10px;">
    <strong><?= $esc($y['nama'] ?? '') ?></strong><br>
    <?= $esc(($a['jalan'] ?? '') . ', ' . ($a['kelurahan'] ?? '') . ', ' . ($a['kecamatan'] ?? '') . ', ' . ($a['kota'] ?? '') . ', ' . ($a['provinsi'] ?? '') . ' ' . ($a['kode_pos'] ?? '')) ?><br>
    <strong>Berdiri:</strong> <?= $esc($y['tahun_berdiri'] ?? '-') ?> |
    <strong>Rekening Resmi:</strong> <?= $esc(($rek['bank'] ?? '') . ' ' . ($rek['nomor'] ?? '') . ' a.n. ' . ($rek['atas_nama'] ?? '')) ?>
  </p>
  <?php endif; ?>
  <div style="overflow-x:auto;">
    <table>
      <thead><tr><th>Dokumen</th><th>Nomor</th><th>Penerbit / Notaris</th><th>Status</th><th>Keterangan</th></tr></thead>
      <tbody>
      <?php foreach ($legal as $l): ?>
        <tr>
          <td><?= $esc($l['dokumen'] ?? '-') ?></td>
          <td><?= $esc($l['nomor'] ?? '-') ?></td>
          <td><?= $esc($l['penerbit_notaris'] ?? '-') ?></td>
          <td><span class="badge ok"><?= $esc($l['status'] ?? '-') ?></span></td>
          <td><?= $esc($l['keterangan'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="card">
  <h2 style="margin-bottom:8px;">Struktur Organisasi &amp; Pengurus</h2>
  <div style="overflow-x:auto;">
    <table>
      <thead><tr><th>ID</th><th>Organ</th><th>Jabatan</th><th>Nama</th><th>Tugas Utama</th></tr></thead>
      <tbody>
      <?php foreach ($org as $o): ?>
        <tr>
          <td><?= $esc($o['id'] ?? '-') ?></td>
          <td><?= $esc($o['organ'] ?? '-') ?></td>
          <td><?= $esc($o['jabatan'] ?? '-') ?></td>
          <td><?= $esc($o['nama'] ?? '-') ?></td>
          <td><?= $esc($o['tugas_utama'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="card">
  <h2 style="margin-bottom:8px;">Profiling Anak Asuh (<?= count($anak) ?>)</h2>
  <div style="overflow-x:auto;">
    <table>
      <thead><tr><th>ID</th><th>Nama</th><th>L/P</th><th>Usia</th><th>Asal Daerah</th><th>Sekolah</th><th>Status Sosial</th><th>Tinggal</th><th>Kebutuhan Utama</th></tr></thead>
      <tbody>
      <?php foreach ($anak as $c): ?>
        <tr>
          <td><?= $esc($c['id'] ?? '-') ?></td>
          <td><?= $esc($c['nama_lengkap'] ?? '-') ?></td>
          <td><?= $esc($c['jenis_kelamin'] ?? '-') ?></td>
          <td><?= $esc($c['usia'] ?? '-') ?> thn</td>
          <td><?= $esc($c['asal_daerah'] ?? '-') ?></td>
          <td><?= $esc(($c['jenjang_sekolah'] ?? '-') . (!empty($c['kelas_semester']) ? ' (' . $c['kelas_semester'] . ')' : '')) ?></td>
          <td><?= $esc($c['status_sosial'] ?? '-') ?></td>
          <td><?= $esc($c['status_tinggal'] ?? '-') ?></td>
          <td><?= $esc($c['kebutuhan_utama'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
