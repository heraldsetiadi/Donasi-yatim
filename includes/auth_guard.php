<?php
require_once __DIR__ . '/../config/app.php';
function require_role($role) {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        header('Location: /modules/auth/login.php');
        exit;
    }
}
