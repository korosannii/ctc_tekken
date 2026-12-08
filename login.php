<?php
require_once "config.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: profile.php");
    exit;
}

$pageTitle = "Login";
$activePage = "";
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) && is_string($_POST["username"])
        ? trim($_POST["username"])
        : "";
    $password = isset($_POST["password"]) && is_string($_POST["password"])
        ? $_POST["password"]
        : "";

    $query = $koneksi->prepare("SELECT id, nama, password_hash FROM anggota WHERE username = ?");

    if ($query) {
        $query->bind_param("s", $username);
        $query->execute();
        $hasil = $query->get_result();
        $anggota = $hasil->fetch_assoc();
        $query->close();

        if ($anggota && password_verify($password, $anggota["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int) $anggota["id"];
            $_SESSION["nama"] = $anggota["nama"];
            header("Location: profile.php");
            exit;
        }
    } else {
        $pesanError = "Query login gagal dibuat: " . $koneksi->error;
    }

    if ($pesanError === "") {
        $pesanError = "Username atau password tidak sesuai.";
    }
}

require "header.php";
?>
<main class="page-main">
    <section class="panel form-panel">
        <p class="eyebrow">AKUN CTC</p>
        <h1>Login</h1>
        <p class="form-note">Masuk untuk mengelola leaderboard dan melihat profil.</p>
        <?php if ($pesanError !== "") { ?><p class="form-message form-error"><?php echo h($pesanError); ?></p><?php } ?>
        <form class="simple-form" method="POST" action="login.php">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="40" autocomplete="username" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <button class="button button-primary" type="submit">Masuk</button>
        </form>
        <p class="form-links">Belum punya akun? <a href="register.php">Buat akun</a></p>
    </section>
</main>
<?php require "footer.php"; ?>
