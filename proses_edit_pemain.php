<?php
require_once "config.php";
wajibLogin();

$idInput = $_POST["id"] ?? "";
$usernameInput = $_POST["username_game"] ?? "";
$karakterInput = $_POST["karakter"] ?? "";
$menangInput = $_POST["menang"] ?? "";
$kalahInput = $_POST["kalah"] ?? "";
$poinInput = $_POST["poin"] ?? "";

$id = is_string($idInput) ? filter_var($idInput, FILTER_VALIDATE_INT) : false;
$username = is_string($usernameInput) ? trim($usernameInput) : "";
$karakter = is_string($karakterInput) ? trim($karakterInput) : "";
$menang = is_string($menangInput) ? filter_var($menangInput, FILTER_VALIDATE_INT) : false;
$kalah = is_string($kalahInput) ? filter_var($kalahInput, FILTER_VALIDATE_INT) : false;
$poin = is_string($poinInput) ? filter_var($poinInput, FILTER_VALIDATE_INT) : false;

if ($id === false || $id < 1 || $username === "" || $karakter === "" ||
    $menang === false || $menang < 0 ||
    $kalah === false || $kalah < 0 ||
    $poin === false || $poin < 0) {
    exit("Data belum lengkap atau jumlah menang, kalah, dan poin bukan angka.");
}

$query = mysqli_prepare(
    $koneksi,
    "UPDATE leaderboard
     SET username_game = ?, karakter = ?, menang = ?, kalah = ?, poin = ?
     WHERE id = ?"
);

if (!$query) {
    exit("Query edit pemain gagal dibuat: " . h(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($query, "ssiiii", $username, $karakter, $menang, $kalah, $poin, $id);

if (!mysqli_stmt_execute($query)) {
    $pesanError = mysqli_stmt_error($query);
    mysqli_stmt_close($query);
    exit("Data pemain gagal diperbarui: " . h($pesanError));
}

mysqli_stmt_close($query);
header("Location: leaderboard.php?status=saved");
exit;
?>
