<?php
date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = '127.0.0.1';
$DB_NAME = 'db_donasi_yatim';
$DB_USER = 'donasi_user';
$DB_PASS = 'donasi123';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

// Ambil akun pengguna dari DB untuk login RBAC
$USERS = [];
foreach ($pdo->query("SELECT nama, email, password, role FROM users WHERE status = 'aktif'") as $u) {
    $USERS[$u['email']] = [
        'nama' => $u['nama'],
        'role' => $u['role'],
        'pass' => $u['password'],
    ];
}

// Muat data dummy langsung dari tabel MariaDB
$_SESSION['programs'] = $pdo->query("SELECT id, nama, kategori, target, terkumpul FROM programs ORDER BY id")->fetchAll();

$_SESSION['donations'] = $pdo->query("
    SELECT d.id, d.donatur, p.nama AS program, d.metode, d.nominal, d.status, d.tanggal, d.bukti, d.catatan
    FROM donations d
    JOIN programs p ON p.id = d.program_id
    ORDER BY d.id DESC
")->fetchAll();

$_SESSION['distributions'] = $pdo->query("
    SELECT pn.id, p.nama AS program, pn.penerima, pn.nominal, pn.tanggal, pn.status
    FROM distributions pn
    JOIN programs p ON p.id = pn.program_id
    ORDER BY pn.id DESC
")->fetchAll();

function rupiah($n) {
    return 'Rp ' . number_format((float)$n, 0, ',', '.');
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
