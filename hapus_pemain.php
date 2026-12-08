<?php
require_once "config.php";
wajibLogin();

$idInput = $_GET["id"] ?? "";
$id = is_string($idInput) ? filter_var($idInput, FILTER_VALIDATE_INT) : false;

if ($id === false || $id < 1) {
    header("Location: leaderboard.php");
    exit;
}

$query = mysqli_prepare($koneksi, "DELETE FROM leaderboard WHERE id = ?");

if (!$query) {
    http_response_code(500);
    exit("Query hapus gagal dibuat: " . h(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($query, "i", $id);

if (!mysqli_stmt_execute($query)) {
    http_response_code(500);
    exit("Data gagal dihapus: " . h(mysqli_stmt_error($query)));
}

mysqli_stmt_close($query);
header("Location: leaderboard.php?status=deleted");
exit;
?>
