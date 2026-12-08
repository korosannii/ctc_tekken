<?php
require_once "config.php";
wajibLogin();

$usernameInput = $_POST["username_game"] ?? "";
$karakterInput = $_POST["karakter"] ?? "";
$menangInput = $_POST["menang"] ?? "";
$kalahInput = $_POST["kalah"] ?? "";
$poinInput = $_POST["poin"] ?? "";

$username = is_string($usernameInput) ? trim($usernameInput) : "";
$karakter = is_string($karakterInput) ? trim($karakterInput) : "";
$menang = is_string($menangInput) ? filter_var($menangInput, FILTER_VALIDATE_INT) : false;
$kalah = is_string($kalahInput) ? filter_var($kalahInput, FILTER_VALIDATE_INT) : false;
$poin = is_string($poinInput) ? filter_var($poinInput, FILTER_VALIDATE_INT) : false;

if ($username === "" || $karakter === "" ||
    $menang === false || $menang < 0 ||
    $kalah === false || $kalah < 0 ||
    $poin === false || $poin < 0) {
    exit("Data belum lengkap atau jumlah menang, kalah, dan poin bukan angka.");
}

$query = mysqli_prepare(
    $koneksi,
    "INSERT INTO leaderboard (username_game, karakter, menang, kalah, poin)
     VALUES (?, ?, ?, ?, ?)"
);

if (!$query) {
    exit("Query tambah pemain gagal dibuat: " . h(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($query, "ssiii", $username, $karakter, $menang, $kalah, $poin);

if (!mysqli_stmt_execute($query)) {
    $pesanError = mysqli_stmt_error($query);
    mysqli_stmt_close($query);
    exit("Data pemain gagal disimpan: " . h($pesanError));
}

mysqli_stmt_close($query);
header("Location: leaderboard.php?status=saved");
exit;
?>
