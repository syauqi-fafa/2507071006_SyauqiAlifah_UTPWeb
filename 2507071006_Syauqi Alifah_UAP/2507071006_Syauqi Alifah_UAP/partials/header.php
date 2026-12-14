<?php
$sudah_login = isset($_SESSION['login']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?> | <?= NAMA_EVENT ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header-utama">
    <div class="brand">
        <img src="assets/logo(1).png" alt="Logo SIM-EVENT" width="44" height="44">
        <span><?= NAMA_EVENT ?></span>
    </div>
    <nav class="menu">
        <?php if ($sudah_login): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php">Data Peserta</a>
            <a href="tambah.php">Tambah Peserta</a>
            <a href="logout.php" class="logout">Logout (<?= htmlspecialchars($_SESSION['nama']) ?>)</a>
        <?php else: ?>
            <a href="auth.php">Login</a>
            <a href="auth.php?mode=register">Registrasi</a>
        <?php endif; ?>
    </nav>
</header>