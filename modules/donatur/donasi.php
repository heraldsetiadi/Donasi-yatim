<?php
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
require_once __DIR__ . '/../../config/app.php';
$__uid = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? null);
if (empty($__uid)) {
    header('Location: /modules/auth/login.php?msg=' . urlencode('Silakan login terlebih dahulu (mis. akun demo donatur) untuk berdonasi.'));
    exit;
}
?>
<?php
require_once __DIR__ . '/../../includes/lang.php';
require_once __DIR__ . '/../../includes/header.php';

$RATES = [
  'IDR' => ['rate' => 1,     'label' => 'IDR (Rp)'],
  'USD' => ['rate' => 16000, 'label' => 'USD ($)'],
  'SGD' => ['rate' => 12000, 'label' => 'SGD (S$)'],
  'MYR' => ['rate' => 3600,  'label' => 'MYR (RM)'],
];

$PROGRAMS = [
  'pangan'     => t('prog_full_pangan'),
  'pendidikan' => t('prog_full_edu'),
  'kesehatan'  => t('prog_full_health'),
];

function fmt_money($idr, $curr,$RATES) {
  if ($curr === 'USD') return '$' . number_format($idr / $RATES['USD']['rate'], 2, '.', ',');
  if ($curr === 'SGD') return 'S$' . number_format($idr / $RATES['SGD']['rate'], 2, '.', ',');
  if ($curr === 'MYR') return 'RM ' . number_format($idr / $RATES['MYR']['rate'], 2, '.', ',');
  return 'Rp ' . number_format($idr, 0, ',', '.');
}

$nominal = isset($_GET['nominal']) ? max(10000, (int) $_GET['nominal']) : 250000;
$freq    = (isset($_GET['freq']) &&$_GET['freq'] === 'monthly') ? 'monthly' : 'once';
$curr    = (isset($_GET['curr']) && isset($RATES[$_GET['curr']])) ? $_GET['curr'] : 'IDR';$prog    = (isset($_GET['prog']) && isset($PROGRAMS[$_GET['prog']])) ?$_GET['prog'] : 'pangan';

$receipt = null;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nominal = max(10000, (int) ($_POST['nominal'] ?? 250000));
  $freq    = (($_POST['freq'] ?? 'once') === 'monthly') ? 'monthly' : 'once';
  $curr    = isset($RATES[$_POST['curr'] ?? 'IDR']) ?$_POST['curr'] : 'IDR';
  $prog    = isset($PROGRAMS[$_POST['prog'] ?? 'pangan']) ?$_POST['prog'] : 'pangan';
  $metode  = trim($_POST['metode'] ?? 'QRIS');
  $anonim  = isset($_POST['anonim']);
  $nama    =$anonim ? 'Hamba Allah' : trim($_POST['nama'] ?? '');
  $kontak  = trim($_POST['kontak'] ?? '');
  $doa     = trim($_POST['doa'] ?? '');

  if (!$anonim && $nama === '') {$error = 'Mohon isi nama lengkap Anda atau centang opsi Hamba Allah (Anonim).';
  } elseif ($kontak === '') {$error = 'Mohon isi email atau nomor WhatsApp untuk pengiriman kuitansi.';
  } else {
    $invoice = 'YKMTC-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 5));
    $receipt = [
      'invoice' => $invoice,
      'waktu'   => date('d M Y, H:i') . ' WIB',
      'nama'    => $nama,
      'kontak'  => $kontak,
      'prog'    => $PROGRAMS[$prog],
      'freq'    => $freq === 'monthly' ? 'Rutin Bulanan' : 'Sekali Donasi',
      'curr'    => $curr,
      'nominal' => $nominal,
      'metode'  => $metode,
      'doa'     => $doa,
    ];

        // Simpan ke tabel donations dengan status awal Menunggu Verifikasi
        $progName = $PROGRAMS[$prog] ?? '';
        $progId = 1;
        if (stripos($progName, 'Pendidikan') !== false || stripos($progName, 'Beasiswa') !== false) {
            $progId = 1;
        } elseif (stripos($progName, 'Santunan') !== false || stripos($progName, 'Rutin') !== false) {
            $progId = 2;
        } elseif (stripos($progName, 'Kesehatan') !== false || stripos($progName, 'Gizi') !== false) {
            $progId = 3;
        } elseif (stripos($progName, 'Operasional') !== false || stripos($progName, 'Panti') !== false) {
            $progId = 4;
        } elseif (stripos($progName, 'Pangan') !== false || stripos($progName, 'Takjil') !== false || stripos($progName, 'Puasa') !== false) {
            $progId = 5;
        }

        $__uid = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? null);
        $catatan = trim(($doa !== '' ? $doa . ' | ' : '') . 'Kontak: ' . $kontak . ' | Invoice: ' . $invoice);
        $stmtDon = $pdo->prepare(
            "INSERT INTO donations (id, user_id, donatur, program_id, metode, nominal, status, tanggal, bukti, catatan)
             VALUES (?, ?, ?, ?, ?, ?, 'Menunggu Verifikasi', CURDATE(), '-', ?)"
        );
        $stmtDon->execute([$invoice, $__uid, $nama, $progId, $metode, $nominal, $catatan]);

    $_SESSION['riwayat_checkout'][] =$receipt;
  }
}

$totalTahunan =$freq === 'monthly' ? $nominal * 12 :$nominal;
?>
<style>
.checkout-grid{display:grid;grid-template-columns:1fr;gap:1.25rem;margin:1.25rem 0}
@media(min-width:900px){.checkout-grid{grid-template-columns:1.35fr .85fr;align-items:start}}
.ck-card{background:#FFF;border:1px solid #E2E8F0;border-radius:22px;padding:1.35rem;box-shadow:0 8px 24px rgba(15,23,42,.05)}
.ck-summary{background:linear-gradient(155deg,#0B132B,#064E3B);color:#FFF;border-radius:22px;padding:1.35rem;box-shadow:0 14px 32px rgba(11,19,43,.2)}
.ck-label{display:block;font-size:.82rem;font-weight:700;color:#334155;margin:.85rem 0 .35rem}
.ck-input,.ck-select,.ck-textarea{width:100%;padding:.7rem .9rem;border:1px solid #CBD5E1;border-radius:12px;font-size:.95rem;background:#F8FAFC;color:#0F172A}
.ck-row{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
.ck-submit{width:100%;margin-top:1.25rem;padding:.85rem;border:none;border-radius:999px;background:linear-gradient(135deg,#D97706,#F59E0B);color:#FFF;font-size:1rem;font-weight:800;cursor:pointer}
.ck-split{display:flex;justify-content:space-between;padding:.55rem 0;border-bottom:1px solid rgba(255,255,255,.12);font-size:.88rem}
.ck-badge{display:inline-block;background:rgba(251,191,36,.16);color:#FBBF24;border:1px solid rgba(251,191,36,.35);border-radius:999px;padding:.25rem .75rem;font-size:.74rem;font-weight:700;margin-bottom:.65rem}
</style>
<?php if ($receipt): ?>
<section class="card" style="max-width:680px;margin:1.5rem auto;border-top:5px solid #059669;">
<span style="display:inline-block;background:#DCFCE7;color:#166534;font-weight:800;font-size:.78rem;padding:.3rem .8rem;border-radius:999px;margin-bottom:.75rem;">&#10004; Instruksi Donasi Berhasil Dibuat</span>
<h2>Terima Kasih, <?= htmlspecialchars($receipt['nama'], ENT_QUOTES, 'UTF-8') ?></h2>
<p style="color:#64748B;">Simpan kode invoice untuk konfirmasi dan pelacakan.</p>
<div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:16px;padding:1rem;margin:1rem 0;font-size:.92rem;">
<div style="display:flex;justify-content:space-between;padding:.35rem 0;"><span>Kode Invoice</span><strong><?= $receipt['invoice'] ?></strong></div>
<div style="display:flex;justify-content:space-between;padding:.35rem 0;"><span>Waktu</span><span><?= $receipt['waktu'] ?></span></div>
<div style="display:flex;justify-content:space-between;padding:.35rem 0;"><span>Program</span><strong><?= htmlspecialchars($receipt['prog'], ENT_QUOTES, 'UTF-8') ?></strong></div>
<div style="display:flex;justify-content:space-between;padding:.35rem 0;"><span><?= t('ck_freq') ?></span><span><?= $receipt['freq'] ?></span></div>
<div style="display:flex;justify-content:space-between;padding:.35rem 0;"><span>Metode Bayar</span><strong><?= htmlspecialchars($receipt['metode'], ENT_QUOTES, 'UTF-8') ?></strong></div>
<div style="display:flex;justify-content:space-between;padding:.55rem 0;margin-top:.4rem;border-top:1px dashed #CBD5E1;font-size:1.1rem;"><span>Total Donasi</span><strong style="color:#065F46;"><?= fmt_money($receipt['nominal'], $receipt['curr'], $RATES) ?></strong></div>
</div>
<?php
// === UBAH DATA REKENING & WHATSAPP ASLI YAYASAN DI SINI ===
$WA_ADMIN   = '6289631853206'; // Ganti nomor WA admin (awali 62)
$REK_INFO = [
  'bsi' => ['bank' => 'Bank Syariah Indonesia (BSI)', 'no' => '7054384909', 'an' => 'Yayasan Keluarga Muslim The Castilla'],
  'va'  => ['bank' => 'BCA / Mandiri / BRI (Demo)',    'no' => '8800-1234-5678', 'an' => 'YKMTC Donasi'],
];
$QRIS_PATH = '/assets/images/qris.png';
$has_qris  = file_exists(__DIR__ . '/../../assets/images/qris.png');
$m_lower   = strtolower($receipt['metode']);
$wa_text   = urlencode("Assalamu'alaikum Admin YKMTC, saya konfirmasi donasi:\nInvoice: {$receipt['invoice']}\nNama: {$receipt['nama']}\nProgram: {$receipt['prog']}\nNominal: " . fmt_money($receipt['nominal'], $receipt['curr'], $RATES) . "\nMetode: {$receipt['metode']}");
?>
<div style="background:#ECFDF5;border:1px solid #A7F3D0;border-radius:16px;padding:1rem;margin:1rem 0;">
  <div id="verifNoticeBox" style="margin:0 0 14px;padding:12px 14px;background:#fff8e1;border:1px solid #f0d58c;border-left:4px solid #d4941a;border-radius:10px;color:#5a4310;font-size:13px;line-height:1.5;"><div style="font-weight:700;margin-bottom:4px;color:#4a3508;">&#9203; Status: Menunggu Verifikasi Bendahara</div><div>Setelah Anda melakukan transfer, donasi Anda akan segera diverifikasi oleh Bendahara YKMTC <strong>dalam waktu kurang dari 1 jam</strong> (jam layanan aktif). Begitu terverifikasi, donasi langsung tercatat pada halaman <strong>Transparansi Donasi</strong> menggunakan kode invoice di atas.</div></div>
      <h3 style="margin:0 0 .5rem;color:#064E3B;font-size:1rem;">Instruksi Pembayaran</h3>
  <?php if (strpos($m_lower, 'qris') !== false): ?>
    <p style="margin:0 0 .6rem;font-size:.88rem;color:#065F46;">Scan QRIS resmi yayasan di bawah ini menggunakan GoPay, OVO, DANA, ShopeePay, atau m-Banking:</p>
    <?php if ($has_qris): ?>
      <div style="text-align:center;background:#FFF;padding:.75rem;border-radius:12px;border:1px solid #E2E8F0;">
        <img src="<?= $QRIS_PATH ?>" alt="QRIS YKMTC" style="max-width:240px;width:100%;height:auto;border-radius:8px;">
      </div>
    <?php else: ?>
      <div style="text-align:center;background:#FFF;padding:1.25rem;border-radius:12px;border:2px dashed #94A3B8;color:#475569;font-size:.86rem;">
        <strong>Gambar QRIS belum diunggah</strong><br>
        Simpan file QRIS asli yayasan ke:<br>
        <code>~/donasi-yatim/assets/images/qris.png</code>
      </div>
    <?php endif; ?>
  <?php elseif (strpos($m_lower, 'bsi') !== false || strpos($m_lower, 'virtual') !== false):
    $r = (strpos($m_lower, 'bsi') !== false) ? $REK_INFO['bsi'] : $REK_INFO['va'];
  ?>
    <div style="background:#FFF;border:1px solid #E2E8F0;border-radius:12px;padding:.85rem;">
      <div style="font-size:.8rem;color:#64748B;"><?= $r['bank'] ?></div>
      <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;margin:.25rem 0;flex-wrap:wrap;">
        <strong id="rekNo" style="font-size:1.25rem;color:#0F172A;letter-spacing:.04em;"><?= $r['no'] ?></strong>
        <button type="button" onclick="navigator.clipboard.writeText('<?= str_replace('-', '', $r['no']) ?>');this.textContent='Tersalin!';" style="background:#065F46;color:#FFF;border:none;border-radius:8px;padding:.35rem .7rem;font-size:.78rem;font-weight:700;cursor:pointer;">Salin Nomor</button>
      </div>
      <div style="font-size:.84rem;color:#334155;">a.n. <strong><?= $r['an'] ?></strong></div>
    </div>
    <p style="margin:.55rem 0 0;font-size:.78rem;color:#475569;">Catatan: nomor di atas masih placeholder. Ganti di bagian <code>$REK_INFO</code> pada <code>donasi.php</code> dengan rekening resmi yayasan.</p>
  <?php else: ?>
    <p style="margin:0;font-size:.88rem;color:#065F46;">Untuk pembayaran internasional (<strong><?= htmlspecialchars($receipt['metode'], ENT_QUOTES, 'UTF-8') ?></strong>), silakan kirim konfirmasi ke admin agar dikirimkan tautan pembayaran / detail SWIFT resmi yayasan.</p>
  <?php endif; ?>
  <a href="https://wa.me/<?= $WA_ADMIN ?>?text=<?= $wa_text ?>" target="_blank" style="display:block;text-align:center;margin-top:.85rem;padding:.7rem 1rem;border-radius:999px;background:#16A34A;color:#FFF;text-decoration:none;font-weight:700;font-size:.9rem;"><?= t('confirm_wa') ?></a>
</div>

<?php if ($receipt['doa'] !== ''): ?><blockquote style="margin:.75rem 0;padding:.75rem 1rem;background:#FFFBEB;border-left:4px solid #D97706;border-radius:8px;color:#78350F;font-style:italic;">"<?= htmlspecialchars($receipt['doa'], ENT_QUOTES, 'UTF-8') ?>"</blockquote><?php endif; ?>
<div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.15rem;"><a href="/index.php" class="btn" style="background:#064E3B;">&larr; Kembali ke Beranda</a><a href="/modules/donatur/donasi.php" class="btn">Buat Donasi Baru</a></div>
</section>
<?php else: ?>
<div style="margin-top:.75rem;">
<a href="/index.php#kalkulator-dampak" style="font-size:.86rem;color:#065F46;text-decoration:none;font-weight:700;"><?= t('ck_back') ?></a>
<h1 style="margin-top:.35rem;font-size:1.6rem;"><?= t('checkout_h1') ?></h1>
<p style="color:#64748B;margin-top:0;"><?= t('ck_sub') ?></p>
</div>
<?php if ($error !== ''): ?><div style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:.8rem 1rem;border-radius:12px;margin-bottom:1rem;font-weight:600;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="POST" class="checkout-grid" id="checkoutForm">
<div class="ck-card">
<h2 style="font-size:1.1rem;margin-bottom:.25rem;"><?= t('ck_sec1') ?></h2>
<label class="ck-label" for="prog"><?= t('ck_prog') ?></label>
<select class="ck-select" name="prog" id="prog" onchange="updateSummary()"><?php foreach ($PROGRAMS as $k => $v): ?><option value="<?= $k ?>" <?= $prog === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
<div class="ck-row">
<div><label class="ck-label" for="curr"><?= t('ck_curr') ?></label><select class="ck-select" name="curr" id="curr" onchange="updateSummary()"><?php foreach ($RATES as $k => $info): ?><option value="<?= $k ?>" <?= $curr === $k ? 'selected' : '' ?>><?= $info['label'] ?></option><?php endforeach; ?></select></div>
<div><label class="ck-label" for="freq"><?= t('ck_freq') ?></label><select class="ck-select" name="freq" id="freq" onchange="updateSummary()"><option value="once" <?= $freq === 'once' ? 'selected' : '' ?>><?= t('ck_once') ?></option><option value="monthly" <?= $freq === 'monthly' ? 'selected' : '' ?>><?= t('ck_monthly') ?></option></select>
      <small id="freqNote" style="display:block;margin-top:6px;font-size:12px;color:#556;line-height:1.4;">Tidak mengikat dan tanpa pemotongan otomatis — pengingat bulanan hanya bersifat sukarela.</small></div>
</div>
<label class="ck-label" for="nominal" id="nominalLabel"><?= t('ck_amount') ?></label>
<input class="ck-input" type="number" name="nominal" id="nominal" min="10000" step="5000" value="<?= $nominal ?>" oninput="updateSummary()" required>
<h2 style="font-size:1.1rem;margin:1.2rem 0 .25rem;"><?= t('ck_sec2') ?></h2>
<label class="ck-label" for="nama"><?= t('ck_name') ?></label>
<input class="ck-input" type="text" name="nama" id="nama" placeholder="<?= t('ck_name_ph') ?>">
<label style="display:flex;align-items:center;gap:.5rem;margin-top:.55rem;font-size:.86rem;color:#475569;"><input type="checkbox" name="anonim" onchange="document.getElementById('nama').disabled=this.checked;"><?= t('ck_anon') ?> (<strong>Hamba Allah</strong>)</label>
<label class="ck-label" for="kontak"><?= t('ck_contact') ?></label>
<input class="ck-input" type="text" name="kontak" id="kontak" placeholder="<?= t('ck_contact_ph') ?>" required>
<label class="ck-label" for="metode"><?= t('ck_method') ?></label>
<select class="ck-select" name="metode" id="metode" onchange="updatePayPreview()">
<optgroup label="Lokal (Indonesia)"><option value="QRIS (GoPay / OVO / DANA / ShopeePay)">QRIS (GoPay / OVO / DANA / ShopeePay)</option><option value="Transfer Bank Syariah Indonesia (BSI)">Transfer Bank Syariah Indonesia (BSI)</option><option value="Virtual Account BCA / Mandiri / BRI">Virtual Account BCA / Mandiri / BRI</option></optgroup>
<optgroup label="Internasional"><option value="Kartu Kredit / Debit Internasional">Kartu Kredit / Debit Internasional</option><option value="PayPal / Wise Transfer Global">PayPal / Wise Transfer Global</option></optgroup>
</select>
<div id="payPreview" style="margin-top:.65rem;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:14px;padding:.9rem;font-size:.86rem;color:#064E3B;"></div>
<label class="ck-label" for="doa"><?= t('ck_prayer') ?></label>
<textarea class="ck-textarea" name="doa" id="doa" rows="2" placeholder="<?= t('ck_prayer_ph') ?>"></textarea>
<button type="submit" class="ck-submit"><?= t('ck_submit') ?></button>
</div>
<aside class="ck-summary">
<span class="ck-badge"><?= t('summary_title') ?></span>
<div style="font-size:.82rem;color:#A7F3D0;">Nominal Pilihan</div>
<div id="sumNominal" style="font-size:1.85rem;font-weight:800;color:#FBBF24;margin:.15rem 0;"><?= fmt_money($nominal, $curr, $RATES) ?></div>
<div id="sumFreqNote" style="font-size:.82rem;color:#D1FAE5;margin-bottom:1rem;"><?= $freq === 'monthly' ? 'Estimasi 1 tahun (×12): ' . fmt_money($totalTahunan, $curr, $RATES) : 'Donasi sekali bayar' ?></div>
<div class="ck-split"><span>Penyaluran Program (88%)</span><strong id="sumProg"><?= fmt_money($nominal * 0.88, $curr, $RATES) ?></strong></div>
<div class="ck-split"><span>Audit &amp; Verifikasi GPS (7%)</span><strong id="sumAudit"><?= fmt_money($nominal * 0.07, $curr, $RATES) ?></strong></div>
<div class="ck-split" style="border:none;"><span>Operasional Sistem (5%)</span><strong id="sumOps"><?= fmt_money($nominal * 0.05, $curr, $RATES) ?></strong></div>
<div style="margin-top:1rem;padding:.75rem;border-radius:12px;background:rgba(255,255,255,.08);font-size:.82rem;color:#ECFDF5;">Estimasi dampak: <strong id="sumImpact">-</strong></div>
</aside>
</form>
<script>
const R={IDR:1,USD:16000,SGD:12000,MYR:3600};
function f(i,c){if(c==='USD')return'$'+(i/R.USD).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});if(c==='SGD')return'S$'+(i/R.SGD).toLocaleString('en-SG',{minimumFractionDigits:2,maximumFractionDigits:2});if(c==='MYR')return'RM '+(i/R.MYR).toLocaleString('ms-MY',{minimumFractionDigits:2,maximumFractionDigits:2});return'Rp '+Math.round(i).toLocaleString('id-ID');}
function updateSummary(){const elNom=document.getElementById('nominal'),elLbl=document.getElementById('nominalLabel'),c=document.getElementById('curr').value,rates={IDR:1,USD:18000,SAR:5000};elNom.min=Math.ceil(10000/(rates[c]||1));elNom.step=(c==='IDR')?5000:1;elNom.setCustomValidity('');if(elLbl)elLbl.textContent=elLbl.textContent.replace(/\([A-Z]+\)/,'('+c+')');const n=Math.max(0,+elNom.value||0),fr=document.getElementById('freq').value,p=document.getElementById('prog').value,t=fr==='monthly'?n*12:n;document.getElementById('sumNominal').textContent=f(n,c)+(fr==='monthly'?' /bln':'');document.getElementById('sumFreqNote').textContent=fr==='monthly'?'Estimasi 1 tahun (×12): '+f(t,c):'Donasi sekali bayar';document.getElementById('sumProg').textContent=f(n*.88,c);document.getElementById('sumAudit').textContent=f(n*.07,c);document.getElementById('sumOps').textContent=f(n*.05,c);document.getElementById('sumImpact').textContent=p==='pangan'?Math.floor(t/25000).toLocaleString('id-ID')+' porsi makan bergizi':(p==='pendidikan'?Math.floor(t/150000).toLocaleString('id-ID')+' bulan beasiswa yatim':Math.floor(t/100000).toLocaleString('id-ID')+' pemeriksaan kesehatan');}
document.addEventListener('DOMContentLoaded',updateSummary);
function updatePayPreview(){
  const el = document.getElementById('payPreview');
  const m = (document.getElementById('metode')?.value || '').toLowerCase();
  if (!el) return;
  if (m.includes('qris')) {
    el.innerHTML = true
      ? '<strong>Scan QRIS Resmi YKMTC:</strong><div style="text-align:center;margin-top:.5rem;background:#FFF;padding:.5rem;border-radius:10px;"><img src="/assets/images/qris.png" alt="QRIS YKMTC" style="max-width:200px;width:100%;border-radius:8px;"></div>'
      : '<strong>QRIS Resmi YKMTC</strong><div style="margin-top:.35rem;background:#FFF;padding:.65rem;border-radius:10px;border:1px dashed #94A3B8;color:#475569;">File gambar QRIS belum ada. Simpan ke: <code>~/donasi-yatim/assets/images/qris.png</code></div>';
  } else if (m.includes('bsi')) {
    el.innerHTML = '<div style="font-size:.78rem;color:#065F46;">Bank Syariah Indonesia (BSI)</div>'
      + '<div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;margin:.2rem 0;flex-wrap:wrap;">'
      + '<strong style="font-size:1.15rem;color:#0F172A;letter-spacing:.03em;">7054384909</strong>'
      + '<button type="button" onclick="navigator.clipboard.writeText(\'7054384909\');this.textContent=\'Tersalin!\';" style="background:#065F46;color:#FFF;border:none;border-radius:8px;padding:.3rem .65rem;font-size:.75rem;font-weight:700;cursor:pointer;">Salin</button></div>'
      + '<div style="font-size:.8rem;color:#334155;">a.n. <strong>Yayasan Keluarga Muslim The Castilla</strong></div>';
  } else if (m.includes('virtual')) {
    el.innerHTML = '<div style="font-size:.78rem;color:#065F46;">Virtual Account BCA / Mandiri / BRI</div>'
      + '<div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;margin:.2rem 0;flex-wrap:wrap;">'
      + '<strong style="font-size:1.15rem;color:#0F172A;letter-spacing:.03em;">8800-1234-5678</strong>'
      + '<button type="button" onclick="navigator.clipboard.writeText(\'880012345678\');this.textContent=\'Tersalin!\';" style="background:#065F46;color:#FFF;border:none;border-radius:8px;padding:.3rem .65rem;font-size:.75rem;font-weight:700;cursor:pointer;">Salin</button></div>'
      + '<div style="font-size:.8rem;color:#334155;">a.n. <strong>YKMTC Donasi</strong></div>';
  } else {
    el.innerHTML = '<strong>Pembayaran Internasional</strong><br><span style="color:#334155;">Detail SWIFT / tautan pembayaran global akan diberikan setelah Anda menekan konfirmasi.</span>';
  }
}
document.addEventListener('DOMContentLoaded', updatePayPreview);

</script>
<?php endif; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
