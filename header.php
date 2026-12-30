<?php
require_once __DIR__ . '/config.php';
// nyokot ngaran file nu lagi dibuka meh menu navbarna aktip
$halAktif = basename($_SERVER['PHP_SELF']);
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?>Rental PS</title>
    <!-- file css kustom dipisah ka folder assets -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <!-- bagian navigasi luhur sederhana -->
    <div class="header">
        <div class="header-isi">
            <a class="judul-web" href="index.php">Rental PS Firman</a>
            <div class="menu">
                <a class="<?= $halAktif == 'index.php' ? 'aktif' : '' ?>" href="index.php">Data Unit</a>
                <?php if ($isAdmin): ?>
                    <!-- menu tambah ngan kaluar lamun nu login role admin -->
                    <a class="<?= $halAktif == 'tambah.php' ? 'aktif' : '' ?>" href="tambah.php">Tambah Data</a>
                <?php endif; ?>
                <?php if (($_SESSION['status'] ?? '') === 'login'): ?>
                    <span class="info-user">Halo, <?= e($_SESSION['username']); ?> (<?= e($_SESSION['role']); ?>)</span>
                    <a href="logout.php">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="wadah">
        <!-- tempat nampilkeun flash message lamun beres nyimpen atawa ngahapus data -->
        <?php if (!empty($_SESSION['pesan_sukses'])): ?>
            <div class="pesan-sukses">
                <?= e($_SESSION['pesan_sukses']); ?>
            </div>
            <?php unset($_SESSION['pesan_sukses']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['pesan_error'])): ?>
            <div class="pesan-error">
                <?= e($_SESSION['pesan_error']); ?>
            </div>
            <?php unset($_SESSION['pesan_error']); ?>
        <?php endif; ?>
