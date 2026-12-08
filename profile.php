<?php
require_once "config.php";
wajibLogin();
$pageTitle = "Profil";
$activePage = "";

$query = $koneksi->prepare("SELECT nama, username FROM anggota WHERE id = ?");
$query->bind_param("i", $_SESSION["user_id"]);
$query->execute();
$anggota = $query->get_result()->fetch_assoc();
$query->close();

if (!$anggota) {
    session_destroy();
    header("Location: login.php");
    exit;
}

require "header.php";
?>
<main class="page-main">
    <section class="content-panel">
        <p class="eyebrow">AKUN CTC</p>
        <h1>Profil Saya</h1>
        <p>Informasi akun yang digunakan untuk masuk ke website CTC.</p>
        <dl class="profile-list">
            <dt>Nama</dt>
            <dd><?php echo h($anggota["nama"]); ?></dd>
            <dt>Username</dt>
            <dd><?php echo h($anggota["username"]); ?></dd>
        </dl>
        <div class="profile-actions">
            <a class="button" href="ubah_password.php">Ubah Password</a>
            <a class="button" href="leaderboard.php">Kembali ke Leaderboard</a>
        </div>
    </section>
</main>
<?php require "footer.php"; ?>
