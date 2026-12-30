<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Metode Pembayaran</title>
<style>
body{font-family:sans-serif;margin:0;padding:14px;background:#f4f7f6}
.card{background:#fff;border-radius:12px;padding:14px}
select,button,.btn{width:100%;padding:10px;border-radius:8px;margin-top:8px;box-sizing:border-box;text-align:center;display:block;text-decoration:none}
.box{margin-top:10px;padding:12px;background:#f1f5f9;border-radius:8px;text-align:center}
.btn{background:#0f5132;color:#fff;border:none;font-weight:bold;cursor:pointer}
.qr{width:190px;height:190px;border-radius:8px;margin:8px auto;display:block;background:#fff;padding:6px}
</style></head><body><div class="card">
<h3 style="margin:0 0 8px;color:#0f5132">Pilih Metode Pembayaran</h3>
<select id="m" onchange="u()">
<option value="qris">QRIS (Semua Bank & E-Wallet)</option>
<option value="bsi">Bank BSI</option><option value="mandiri">Bank Mandiri</option>
<option value="bca">Bank BCA</option><option value="ew">DANA / GoPay / OVO</option>
</select><div class="box" id="i"></div>
<button class="btn" id="b" onclick="s()">Salin Nomor / Tujuan</button>
<p><a href="/index.php" style="color:#0f5132">&larr; Kembali ke Beranda</a></p>
</div><script>
const qr='https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=QRIS-YKMTC-DEMO';
const d={
qris:['QRIS Yayasan (Simulasi)','Scan atau simpan gambar untuk BCA mobile / e-wallet',qr,1],
bsi:['Bank BSI','a.n. YKMTC (Simulasi)','7123456789',0],
mandiri:['Bank Mandiri','a.n. YKMTC (Simulasi)','1230009876543',0],
bca:['Bank BCA','a.n. YKMTC (Simulasi)','1234567890',0],
ew:['DANA/GoPay/OVO','a.n. Bendahara (Simulasi)','081234567890',0]};
let c='',isQ=0;
function u(){const v=d[m.value];c=v[2];isQ=v[3];
if(isQ){i.innerHTML=`<b>${v[0]}</b><br><small>${v[1]}</small><img class="qr" src="${c}" alt="QRIS">`;b.textContent='Simpan / Unduh QRIS';}
else{i.innerHTML=`<b>${v[0]}</b><br><small>${v[1]}</small><br><b style="font-size:20px;color:#0f5132">${c}</b>`;b.textContent='Salin Nomor / Tujuan';}}
function s(){if(isQ){window.open(c,'_blank');}else{navigator.clipboard.writeText(c).then(()=>alert('Disalin: '+c));}}
u();
</script></body></html>
