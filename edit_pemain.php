<?php
require_once "config.php";
wajibLogin();

$idInput = $_GET["id"] ?? "";
$id = is_string($idInput) ? filter_var($idInput, FILTER_VALIDATE_INT) : false;

if ($id === false || $id < 1) {
    header("Location: leaderboard.php");
    exit;
}

$query = mysqli_prepare($koneksi, "SELECT * FROM leaderboard WHERE id = ?");
if (!$query) {
    http_response_code(500);
    exit("Query edit pemain gagal dibuat: " . h(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($query, "i", $id);

if (!mysqli_stmt_execute($query)) {
    $pesanError = mysqli_stmt_error($query);
    mysqli_stmt_close($query);
    http_response_code(500);
    exit("Data pemain gagal diambil: " . h($pesanError));
}

$hasil = mysqli_stmt_get_result($query);
$pemain = mysqli_fetch_array($hasil);
mysqli_stmt_close($query);

if (!$pemain) {
    header("Location: leaderboard.php");
    exit;
}

$pageTitle = "Edit Pemain";
$activePage = "leaderboard";
require "header.php";
?>
<main class="page-main">
    <section class="panel form-panel">
        <p class="eyebrow">LEADERBOARD</p>
        <h1>Edit Pemain</h1>
        <p class="form-note">Ubah data pemain, lalu simpan perubahan.</p>
        <form class="simple-form" method="POST" action="proses_edit_pemain.php">
            <input type="hidden" name="id" value="<?php echo h($pemain["id"]); ?>">

            <label for="username_game">Username game</label>
            <input id="username_game" name="username_game" type="text" maxlength="40" value="<?php echo h($pemain["username_game"]); ?>" required>

            <label for="karakter">Karakter utama</label>
            <input id="karakter" name="karakter" type="text" maxlength="40" value="<?php echo h($pemain["karakter"]); ?>" required>

            <label for="menang">Jumlah menang</label>
            <input id="menang" name="menang" type="number" min="0" value="<?php echo h($pemain["menang"]); ?>" required>

            <label for="kalah">Jumlah kalah</label>
            <input id="kalah" name="kalah" type="number" min="0" value="<?php echo h($pemain["kalah"]); ?>" required>

            <label for="poin">Poin</label>
            <input id="poin" name="poin" type="number" min="0" value="<?php echo h($pemain["poin"]); ?>" required>

            <button class="button button-primary" type="submit">Simpan Perubahan</button>
        </form>
        <p class="form-links"><a href="leaderboard.php">Kembali ke leaderboard</a></p>
    </section>
</main>
<?php require "footer.php"; ?>
