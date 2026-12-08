<?php
require_once "config.php";
wajibLogin();
$pageTitle = "Tambah Pemain";
$activePage = "leaderboard";
require "header.php";
?>
<main class="page-main">
    <section class="panel form-panel">
        <p class="eyebrow">LEADERBOARD</p>
        <h1>Tambah Pemain</h1>
        <p class="form-note">Isi data pemain baru pada formulir berikut.</p>
        <form class="simple-form" method="POST" action="proses_tambah_pemain.php">
            <label for="username_game">Username game</label>
            <input id="username_game" name="username_game" type="text" maxlength="40" required>

            <label for="karakter">Karakter utama</label>
            <input id="karakter" name="karakter" type="text" maxlength="40" required>

            <label for="menang">Jumlah menang</label>
            <input id="menang" name="menang" type="number" min="0" value="0" required>

            <label for="kalah">Jumlah kalah</label>
            <input id="kalah" name="kalah" type="number" min="0" value="0" required>

            <label for="poin">Poin</label>
            <input id="poin" name="poin" type="number" min="0" value="0" required>

            <button class="button button-primary" type="submit">Simpan Pemain</button>
        </form>
        <p class="form-links"><a href="leaderboard.php">Kembali ke leaderboard</a></p>
    </section>
</main>
<?php require "footer.php"; ?>
