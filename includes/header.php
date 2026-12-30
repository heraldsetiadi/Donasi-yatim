<?php
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/../config/app.php';
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YKMTC Donasi - Yayasan Keluarga Muslim The Castilla</title>
  <link rel="stylesheet" href="/assets/css/style.css?v=6">
  <style>
    .site-header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: #FFFFFF;
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }
    .nav-container {
      max-width: 1140px;
      margin: 0 auto;
      padding: 0.65rem 1rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      position: relative;
    }
    .brand.brand-with-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      line-height: 1.15;
    }
    .brand-logo {
      width: 40px !important;
      height: 40px !important;
      border-radius: 50%;
      background: #ECFDF5;
      padding: 2px;
      object-fit: contain;
      border: 1.5px solid #A7F3D0;
      flex-shrink: 0;
    }
    .brand-text {
      font-weight: 800;
      font-size: 0.95rem;
      color: #0F172A;
    }
    .brand-sub {
      display: block;
      font-size: 0.62rem;
      font-weight: 700;
      letter-spacing: 0.05em;
      color: #065F46;
      margin-top: 2px;
    }
    .header-actions {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      flex-shrink: 0;
    }
    .header-cta {
      background: linear-gradient(135deg, #D97706, #F59E0B);
      color: #FFFFFF !important;
      text-decoration: none;
      font-weight: 700;
      font-size: 0.78rem;
      padding: 0.45rem 0.85rem;
      border-radius: 999px;
      white-space: nowrap;
    }
    .menu-toggle {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #F1F5F9;
      color: #0F172A;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      width: 36px;
      height: 36px;
      font-size: 1.15rem;
      cursor: pointer;
    }
    .nav-links {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: #FFFFFF;
      padding: 0.9rem 1rem;
      flex-direction: column;
      gap: 0.4rem;
      border-bottom: 2px solid #065F46;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
    }
    .nav-links.open { display: flex; }
    .nav-links a {
      text-decoration: none;
      font-size: 0.92rem;
      font-weight: 600;
      color: #0F172A;
      padding: 0.5rem 0.75rem;
      border-radius: 8px;
    }
    .nav-links a:hover { background: #F0FDF4; color: #065F46; }
    .nav-links a.nav-cta {
      background: #064E3B;
      color: #FFFFFF !important;
      text-align: center;
    }
    @media (min-width: 960px) {
      .menu-toggle, .header-actions { display: none; }
      .nav-links {
        display: flex;
        position: static;
        flex-direction: row;
        align-items: center;
        background: transparent;
        padding: 0;
        border: none;
        box-shadow: none;
        gap: 0.35rem;
      }
    }
  
#program, #kalkulator-dampak, #transparansi, #alokasi-dana { scroll-margin-top: 85px; }
</style>
<meta name="google" content="notranslate">
</head>
<body>
<header class="site-header">
  <div class="nav-container">
    <a class="brand brand-with-logo" href="/index.php">
      <img class="brand-logo" src="/assets/images/img_001.png" alt="Logo YKMTC">
      <span class="brand-text">
        YKMTC Donasi
        <span class="brand-sub"><?= t('site_sub') ?></span>
      </span>
    </a>
    <div class="header-actions">
      <a class="header-cta" href="/modules/donatur/donasi.php"><?= t('donate_btn') ?></a>
      <button class="menu-toggle" type="button" aria-label="Menu" onclick="document.getElementById('mainNav').classList.toggle('open')">&#9776;</button>
    </div>
    <nav class="nav-links" id="mainNav">
      <a href="/index.php" onclick="document.getElementById('mainNav').classList.remove('open')"><?= t('nav_home') ?></a>
      <a href="/index.php#program" onclick="setTimeout(function(){document.getElementById('mainNav').classList.remove('open');},80);var el=document.getElementById('program');if(el){el.scrollIntoView({behavior:'smooth',block:'start'});return false;}"><?= t('nav_program') ?></a>
      <a href="/index.php#kalkulator-dampak" onclick="setTimeout(function(){document.getElementById('mainNav').classList.remove('open');},80);var el=document.getElementById('kalkulator-dampak');if(el){el.scrollIntoView({behavior:'smooth',block:'start'});return false;}"><?= t('nav_calc') ?></a>
      <a href="/index.php#transparansi" onclick="setTimeout(function(){document.getElementById('mainNav').classList.remove('open');},80);var el=document.getElementById('transparansi');if(el){el.scrollIntoView({behavior:'smooth',block:'start'});return false;}"><?= t('nav_transp') ?></a>
      <a href="/modules/infografis/infografis_demo.php"><?= t('nav_info') ?></a>
      <?php if ($user): ?>
        <a href="/modules/<?= e($user['role']) ?>/dashboard.php">Dashboard (<?= ucfirst(e($user['role'])) ?>)</a>
        <?php if ($user['role'] === 'admin'): ?>
          <a href="/modules/admin/users.php">Manajemen User</a>
        <?php endif; ?>
        <a class="nav-cta" href="/modules/auth/logout.php">Keluar</a>
      <?php else: ?>
        <a class="nav-cta" href="/modules/auth/login.php"><?= t('nav_login') ?></a>
      <?php endif; ?>
    <a href="/gis_demo.php">Peta GIS</a>
      <a href="/#profil-yayasan">Profil Yayasan</a>
</nav>
  </div>
<div class="lang-switch" style="display:flex;gap:6px;align-items:center;padding:6px 14px;flex-wrap:wrap;">
  <span style="font-size:12px;font-weight:600;color:#475569;">🌐 <?= t('choose_lang') ?>:</span>
  <a href="?lang=id" style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;text-decoration:none;border:1px solid #cbd5e1;background:<?= $LANG==='id'?'#064E3B':'#fff' ?>;color:<?= $LANG==='id'?'#fff':'#334155' ?>;">ID</a>
  <a href="?lang=en" style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;text-decoration:none;border:1px solid #cbd5e1;background:<?= $LANG==='en'?'#064E3B':'#fff' ?>;color:<?= $LANG==='en'?'#fff':'#334155' ?>;">EN</a>
  <a href="?lang=ar" style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;text-decoration:none;border:1px solid #cbd5e1;background:<?= $LANG==='ar'?'#064E3B':'#fff' ?>;color:<?= $LANG==='ar'?'#fff':'#334155' ?>;">AR</a>
</div>
</header>
<main class="container">
