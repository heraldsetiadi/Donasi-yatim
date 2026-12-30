<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Infografis Donasi</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>body{font-family:sans-serif;padding:14px;background:#f8fafc;color:#1e293b}
.card{background:#fff;padding:14px;border-radius:12px;margin-bottom:14px;box-shadow:0 2px 8px rgba(0,0,0,.06)}
h2{margin:0 0 12px}h4{margin:0 0 8px}</style></head><body>
<h2>Infografis Donasi 2026</h2>
<div class="card"><h4>1. Donasi Dominan (Juta Rp)</h4><canvas id="c1"></canvas></div>
<div class="card"><h4>2. Masuk vs Penyaluran (Juta Rp)</h4><canvas id="c2"></canvas></div>
<div class="card"><h4>3. Penyaluran Terbanyak (Juta Rp)</h4><canvas id="c3"></canvas></div>
<div class="card"><h4>4. Metode Pembayaran</h4><canvas id="c4"></canvas></div>
<script>
const M='#ef4444',K='#eab308',B='#2563eb',H='#16a34a';
new Chart(c1,{type:'doughnut',data:{labels:['Santunan','Beasiswa','Pangan','Renovasi'],datasets:[{data:[72,48,35,18],backgroundColor:[B,K,H,M]}]}});
new Chart(c2,{type:'bar',data:{labels:['Jan','Feb','Mar','Apr','Mei','Jun'],datasets:[{label:'Masuk',data:[12,15,18,26,14,16],backgroundColor:B},{label:'Salur',data:[9,11,14,21,12,13],backgroundColor:M},{label:'Target',data:[15,15,18,22,16,16],backgroundColor:K}]}});
new Chart(c3,{type:'bar',data:{labels:['Pendidikan','Makan','Santunan','Asrama'],datasets:[{label:'Juta Rp',data:[52,41,28,13],backgroundColor:[M,K,B,H]}]},options:{indexAxis:'y'}});
new Chart(c4,{type:'pie',data:{labels:['QRIS','Transfer','e-Wallet','Tunai'],datasets:[{data:[74,68,28,15],backgroundColor:[B,H,K,M]}]}});
</script></body></html>
