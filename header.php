<?php
$pageTitle = isset($pageTitle) ? $pageTitle : "CTC";
$activePage = isset($activePage) ? $activePage : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?> | Caltex Tekken Community</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php">
            <span class="brand-logo"><img src="assets/ctc-logo.png?v=2" alt="Logo CTC"></span>
            <span class="brand-name">Caltex Tekken Community</span>
        </a>
        <button class="menu-toggle" id="menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false">
            Menu
        </button>
        <nav class="site-nav" id="site-nav" aria-label="Navigasi utama">
            <a href="index.php">Beranda</a>
            <a href="tournament.php"<?php echo $activePage === "tournament" ? ' class="active"' : ""; ?>>Turnamen</a>
            <a href="leaderboard.php"<?php echo $activePage === "leaderboard" ? ' class="active"' : ""; ?>>Leaderboard</a>
            <a href="activity.php"<?php echo $activePage === "activity" ? ' class="active"' : ""; ?>>Aktivitas</a>
            <a href="gallery.php"<?php echo $activePage === "gallery" ? ' class="active"' : ""; ?>>Galeri</a>
            <a href="about.php"<?php echo $activePage === "about" ? ' class="active"' : ""; ?>>Tentang</a>
            <?php if (!empty($_SESSION["user_id"])) { ?>
                <a class="nav-account" href="profile.php">Profil</a>
                <a href="logout.php">Keluar</a>
            <?php } else { ?>
                <a class="nav-account" href="login.php">Login</a>
            <?php } ?>
        </nav>
    </header>
