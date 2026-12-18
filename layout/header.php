<?php
$judul_halaman = $judul_halaman ?? 'Beranda';
$menu_aktif    = $menu_aktif ?? '';

$menu = [
    'beranda'  => ['Beranda',  'index.php'],
    'anggota'  => ['Anggota',  'anggota.php'],
    'kegiatan' => ['Kegiatan', 'kegiatan.php'],
    'absensi'  => ['Absensi',  'absensi.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul_halaman) ?> | Sistem Informasi UKM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="container topbar__inner">
        <a class="brand" href="index.php">Sistem Informasi UKM</a>

        <nav class="nav" aria-label="Menu utama">
            <?php foreach ($menu as $kunci => [$label, $url]): ?>
                <a href="<?= $url ?>"
                   class="nav__link<?= $kunci === $menu_aktif ? ' is-active' : '' ?>"
                   <?= $kunci === $menu_aktif ? 'aria-current="page"' : '' ?>>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main class="container main">
    <h1 class="page-title"><?= htmlspecialchars($judul_halaman) ?></h1>