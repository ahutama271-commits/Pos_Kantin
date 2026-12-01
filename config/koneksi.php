<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_pos_kantin';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL aktif dan database db_pos_kantin sudah dibuat. Detail: ' . htmlspecialchars($conn->connect_error));
}
$conn->set_charset('utf8mb4');
