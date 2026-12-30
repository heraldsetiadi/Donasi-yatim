<?php
$d=[
['Donatur','Indonesia','Hamba Allah','Tangerang Selatan',290000,-6.3189,106.6787],
['Donatur','Indonesia','Ahmad Fauzi','Jakarta Selatan',100000,-6.2615,106.8106],
['Donatur','Indonesia','Hamba Allah','Bandung',250000,-6.9175,107.6191],
['Donatur','Luar Negeri','Anonymous Donor','Kuala Lumpur, MY',500000,3.139,101.6869],
['Donatur','Luar Negeri','Anonymous Donor','Singapura',1000000,1.3521,103.8198],
['Donatur','Luar Negeri','فاعل خير','Riyadh, SA',2000000,24.7136,46.6753],
['Donatur','Luar Negeri','فاعل خير','Jeddah, SA',1500000,21.4858,39.1925],
['Penyaluran','Indonesia','10 anak asuh','Depok',50000000,-6.4025,106.7942],
['Penyaluran','Indonesia','Anak asuh rt3','Bogor',2500000,-6.5971,106.806],
['Penyaluran','Indonesia','30 anak asuh','Surabaya',30000000,-7.2575,112.7521]];
$jId=3;$jLn=4;$jSl=3;
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Peta GIS Simulasi</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
body{font-family:sans-serif;margin:0;padding:12px;background:#f4f7f6}
.card{background:#fff;border-radius:12px;padding:12px}
#map{height:400px;width:100%;border-radius:10px;margin:8px 0}
.note{font-size:13px;background:#fef3c7;color:#92400e;padding:8px;border-radius:8px}
.row{display:flex;gap:6px;margin:8px 0;text-align:center;font-size:13px}
.box{flex:1;background:#f1f5f9;padding:6px;border-radius:8px}
.btn{display:inline-block;padding:8px 12px;background:#0f5132;color:#fff;text-decoration:none;border-radius:8px}
</style></head>
<body><div class="card"><h3 style="margin:0 0 6px;color:#0f5132">Peta GIS Donasi (ID & Luar Negeri)</h3>
<div class="note">Data simulasi (dummy), bukan alamat asli.</div>
<div class="row"><div class="box"><b><?=$jId?></b><br>Donatur ID</div>
<div class="box"><b><?=$jLn?></b><br>Luar Negeri</div>
<div class="box"><b><?=$jSl?></b><br>Penyaluran</div></div>
<div class="leg" style="display:flex;gap:10px;flex-wrap:wrap;font-size:12px;margin:6px 0"><span><i style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#0f5132;margin-right:4px"></i>Donatur ID</span><span><i style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#2563eb;margin-right:4px"></i>Donatur Luar</span><span><i style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#d97706;margin-right:4px"></i>Penyaluran</span></div>
<div id="map"></div><a class="btn" href="/index.php">Kembali</a></div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const d=<?=json_encode($d)?>,m=L.map('map').setView([8,76],4),g=L.featureGroup();
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:18}).addTo(m);
d.forEach(i=>{const c=i[0]=='Donatur'?(i[1]=='Luar Negeri'?'#2563eb':'#0f5132'):'#d97706';
L.circleMarker([i[5],i[6]],{radius:9,fillColor:c,color:'#fff',weight:2,fillOpacity:.9}).addTo(g)
.bindPopup(`<b>${i[0]}</b><br>${i[2]}<br>${i[3]}<br>Rp ${i[4].toLocaleString('id-ID')}<br><a href="https://maps.google.com/?q=${i[5]},${i[6]}" target="_blank">Maps</a>`);});
g.addTo(m);m.fitBounds(g.getBounds().pad(.18));
</script></body></html>
