<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = new mysqli("localhost", "root", "", "ctc_tekken");

if ($koneksi->connect_error) {
    http_response_code(500);
    exit("Koneksi database gagal: " . htmlspecialchars($koneksi->connect_error, ENT_QUOTES, "UTF-8"));
}

$koneksi->set_charset("utf8mb4");

function h($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

function wajibLogin()
{
    if (empty($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}
?>
