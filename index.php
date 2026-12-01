<?php
require_once __DIR__ . '/config/koneksi.php';
if (isset($_SESSION['admin'])) {
    header('Location: admin/dashboard.php');
} else {
    header('Location: auth/login.php');
}
exit;
