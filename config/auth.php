<?php
require_once __DIR__ . '/koneksi.php';
function wajib_login(): void {
    if (empty($_SESSION['admin'])) {
        header('Location: ../auth/login.php');
        exit;
    }
}
