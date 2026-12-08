<?php
require_once "config.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: profile.php");
    exit;
}

$pageTitle = "Buat Akun";
$activePage = "";
$pesanError = "";
$nama = "";
$username = "";
$pesanSukses = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = isset($_POST["nama"]) && is_string($_POST["nama"]) ? trim($_POST["nama"]) : "";
    $username = isset($_POST["username"]) && is_string($_POST["username"])
        ? trim($_POST["username"])
        : "";
    $password = isset($_POST["password"]) && is_string($_POST["password"])
        ? $_POST["password"]
        : "";
    $konfirmasi = isset($_POST["konfirmasi_password"]) && is_string($_POST["konfirmasi_password"])
        ? $_POST["konfirmasi_password"]
        : "";

    if ($nama === "" || $username === "") {
        $pesanError = "Nama dan username harus diisi.";
    } elseif (strlen($username) > 40) {
        $pesanError = "Username maksimal 40 karakter.";
    } elseif (strlen($password) < 6) {
        $pesanError = "Password harus memiliki minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesanError = "Konfirmasi password tidak sama.";
    } else {
        $cek = $koneksi->prepare("SELECT id FROM anggota WHERE username = ?");

        if ($cek) {
            $cek->bind_param("s", $username);
            $cek->execute();
            $akunAda = $cek->get_result()->fetch_assoc();
            $cek->close();

            if ($akunAda) {
                $pesanError = "Username sudah digunakan. Pilih username lain.";
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $simpan = $koneksi->prepare(
                    "INSERT INTO anggota (nama, username, password_hash) VALUES (?, ?, ?)"
                );

                if ($simpan) {
                    $simpan->bind_param("sss", $nama, $username, $passwordHash);
                    if ($simpan->execute()) {
                        $pesanSukses = "Akun berhasil dibuat. Silakan login.";
                        $nama = "";
                        $username = "";
                    } else {
                        $pesanError = "Akun gagal disimpan: " . $simpan->error;
                    }
                    $simpan->close();
                } else {
                    $pesanError = "Query pendaftaran gagal dibuat: " . $koneksi->error;
                }
            }
        } else {
            $pesanError = "Query pengecekan username gagal dibuat: " . $koneksi->error;
        }
    }
}

require "header.php";
?>
<main class="page-main">
    <section class="panel form-panel">
        <p class="eyebrow">AKUN CTC</p>
        <h1>Buat Akun</h1>
        <p class="form-note">Daftar untuk masuk dan mengelola data leaderboard.</p>
        <?php if ($pesanError !== "") { ?><p class="form-message form-error"><?php echo h($pesanError); ?></p><?php } ?>
        <?php if ($pesanSukses !== "") { ?><p class="form-message"><?php echo h($pesanSukses); ?></p><?php } ?>
        <form class="simple-form" method="POST" action="register.php">
            <label for="nama">Nama</label>
            <input id="nama" name="nama" type="text" maxlength="100" value="<?php echo h($nama); ?>" autocomplete="name" required>

            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="40" value="<?php echo h($username); ?>" autocomplete="username" required>

            <label for="password">Password (minimal 6 karakter)</label>
            <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" required>

            <label for="konfirmasi_password">Ulangi password</label>
            <input id="konfirmasi_password" name="konfirmasi_password" type="password" minlength="6" autocomplete="new-password" required>

            <button class="button button-primary" type="submit">Daftar</button>
        </form>
        <p class="form-links">Sudah punya akun? <a href="login.php">Login</a></p>
    </section>
</main>
<?php require "footer.php"; ?>
