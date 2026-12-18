<?php
$judul_halaman = 'Beranda';
$menu_aktif    = 'beranda';
include 'layout/header.php';
?>

<p class="lead">Kelola data anggota, jadwal kegiatan, dan kehadiran UKM dalam satu tempat.</p>

<section class="grid">
    <a class="panel" href="anggota.php">
        <h2>Anggota</h2>
        <p>Tambah, ubah, dan hapus data anggota UKM.</p>
    </a>
    <a class="panel" href="kegiatan.php">
        <h2>Kegiatan</h2>
        <p>Atur jadwal rapat, latihan, dan acara.</p>
    </a>
    <a class="panel" href="absensi.php">
        <h2>Absensi</h2>
        <p>Catat siapa yang hadir di setiap kegiatan.</p>
    </a>
</section>

<?php include 'layout/footer.php'; ?>