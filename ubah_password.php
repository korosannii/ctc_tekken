<?php
require_once "config.php";
wajibLogin();
$pageTitle = "Ubah Password";
$activePage = "";
$pesanError = "";
$pesanSukses = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $passwordLama = isset($_POST["password_lama"]) && is_string($_POST["password_lama"])
        ? $_POST["password_lama"]
        : "";
    $passwordBaru = isset($_POST["password_baru"]) && is_string($_POST["password_baru"])
        ? $_POST["password_baru"]
        : "";
    $konfirmasi = isset($_POST["konfirmasi_password"]) && is_string($_POST["konfirmasi_password"])
        ? $_POST["konfirmasi_password"]
        : "";

    if (strlen($passwordBaru) < 6) {
        $pesanError = "Password baru harus memiliki minimal 6 karakter.";
    } elseif ($passwordBaru !== $konfirmasi) {
        $pesanError = "Konfirmasi password baru tidak sama.";
    } else {
        $query = $koneksi->prepare("SELECT password_hash FROM anggota WHERE id = ?");
        $query->bind_param("i", $_SESSION["user_id"]);
        $query->execute();
        $anggota = $query->get_result()->fetch_assoc();
        $query->close();

        if (!$anggota || !password_verify($passwordLama, $anggota["password_hash"])) {
            $pesanError = "Password lama tidak sesuai.";
        } else {
            $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);
            $simpan = $koneksi->prepare("UPDATE anggota SET password_hash = ? WHERE id = ?");

            if ($simpan) {
                $simpan->bind_param("si", $passwordHash, $_SESSION["user_id"]);
                if ($simpan->execute()) {
                    $pesanSukses = "Password berhasil diperbarui.";
                } else {
                    $pesanError = "Password gagal diperbarui: " . $simpan->error;
                }
                $simpan->close();
            } else {
                $pesanError = "Query ubah password gagal dibuat: " . $koneksi->error;
            }
        }
    }
}

require "header.php";
?>
<main class="page-main">
    <section class="panel form-panel">
        <p class="eyebrow">PENGATURAN AKUN</p>
        <h1>Ubah Password</h1>
        <p class="form-note">Halaman ini terpisah dari halaman profil.</p>
        <?php if ($pesanError !== "") { ?><p class="form-message form-error"><?php echo h($pesanError); ?></p><?php } ?>
        <?php if ($pesanSukses !== "") { ?><p class="form-message"><?php echo h($pesanSukses); ?></p><?php } ?>
        <form class="simple-form" method="POST" action="ubah_password.php">
            <label for="password_lama">Password lama</label>
            <input id="password_lama" name="password_lama" type="password" autocomplete="current-password" required>

            <label for="password_baru">Password baru</label>
            <input id="password_baru" name="password_baru" type="password" minlength="6" autocomplete="new-password" required>

            <label for="konfirmasi_password">Ulangi password baru</label>
            <input id="konfirmasi_password" name="konfirmasi_password" type="password" minlength="6" autocomplete="new-password" required>

            <button class="button button-primary" type="submit">Simpan Password</button>
        </form>
        <p class="form-links"><a href="profile.php">Kembali ke profil</a></p>
    </section>
</main>
<?php require "footer.php"; ?>
