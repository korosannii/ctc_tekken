<?php
require_once "config.php";

$pageTitle = "Leaderboard";
$activePage = "leaderboard";
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM leaderboard ORDER BY poin DESC, menang DESC"
);

require "header.php";
?>
<main class="page-main">
    <div class="page-heading">
        <div>
            <p class="eyebrow">CALTEX TEKKEN COMMUNITY</p>
            <h1>Leaderboard</h1>
            <p class="page-description">Peringkat pemain CTC berdasarkan poin pertandingan.</p>
        </div>
        <?php if (!empty($_SESSION["user_id"])) { ?>
            <a class="button button-primary" href="tambah_pemain.php">+ Tambah Pemain</a>
        <?php } ?>
    </div>

    <?php if (!$query) { ?>
        <p class="form-message form-error">Data gagal ditampilkan: <?php echo h(mysqli_error($koneksi)); ?></p>
    <?php } ?>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "deleted") { ?>
        <p class="form-message">Data pemain berhasil dihapus.</p>
    <?php } elseif (isset($_GET["status"]) && $_GET["status"] === "saved") { ?>
        <p class="form-message">Data pemain berhasil disimpan.</p>
    <?php } ?>

    <section class="panel table-panel">
        <div class="table-heading">
            <h2>Daftar Pemain</h2>
            <?php if (empty($_SESSION["user_id"])) { ?>
                <a class="text-link" href="login.php">Login untuk mengelola data</a>
            <?php } ?>
        </div>
        <?php if ($query && mysqli_num_rows($query) > 0) { ?>
            <div class="table-wrap">
                <table class="leaderboard-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Username Game</th>
                            <th>Karakter</th>
                            <th>Menang</th>
                            <th>Kalah</th>
                            <th>Poin</th>
                            <?php if (!empty($_SESSION["user_id"])) { ?><th>Aksi</th><?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 0;
                        while ($pemain = mysqli_fetch_array($query)) {
                            $nomor++;
                        ?>
                            <tr>
                                <td class="rank-number"><?php echo $nomor; ?></td>
                                <td><span class="player-handle"><?php echo h($pemain["username_game"]); ?></span></td>
                                <td><?php echo h($pemain["karakter"]); ?></td>
                                <td><?php echo h($pemain["menang"]); ?></td>
                                <td><?php echo h($pemain["kalah"]); ?></td>
                                <td class="points"><?php echo h($pemain["poin"]); ?></td>
                                <?php if (!empty($_SESSION["user_id"])) { ?>
                                    <td>
                                        <div class="action-cell">
                                            <a class="button button-small" href="edit_pemain.php?id=<?php echo h($pemain["id"]); ?>">Edit</a>
                                            <a class="button button-small button-danger" href="hapus_pemain.php?id=<?php echo h($pemain["id"]); ?>">Hapus</a>
                                        </div>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } elseif ($query) { ?>
            <p class="empty-state">Belum ada data pemain di leaderboard.</p>
        <?php } ?>
    </section>
</main>
<?php require "footer.php"; ?>
