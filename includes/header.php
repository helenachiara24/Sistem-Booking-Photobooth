<?php
$base = $base ?? '';
$login = $_SESSION['role'] ?? null;
$layout = !empty($authPage) ? 'auth' : ($login === 'admin' ? 'admin' : 'top');
$here = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Booking Photobooth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link href="<?= $base ?>assets/style.css" rel="stylesheet">
</head>
<body>

<?php if($layout === 'auth'){ ?>
<div class="auth-wrap">
    <section class="auth-side">
        <span class="logo">LOGO</span>
        <h1>Sistem Booking Photobooth</h1>
        <p>Pesan photobooth untuk acaramu dengan mudah,<br>pilih paket, jadwal, dan bayar dalam satu tempat.</p>
        <div class="illu">Ilustrasi / foto photobooth</div>
    </section>
    <main class="auth-main">

<?php } elseif($layout === 'admin'){ ?>
<div class="admin-wrap">
    <aside class="side">
        <span class="brand mb-3"><span class="logo">LOGO</span>Photobooth<br>Admin</span>
        <?php
        $menu = ['dashboard.php'=>'Dashboard', 'kelola.php'=>'Kelola Data', 'jadwal.php'=>'Jadwal',
            'booking.php'=>'Booking', 'pembayaran.php'=>'Pembayaran', 'laporan.php'=>'Laporan'];
        foreach($menu as $file => $nama){ ?>
            <a class="item <?= $here === $file ? 'active' : '' ?>" href="<?= $base ?>admin/<?= $file ?>"><?= $nama ?></a>
        <?php } ?>
        <div class="mt-auto"><a class="btn btn-outline-secondary btn-sm" href="<?= $base ?>logout.php">Logout</a></div>
    </aside>
    <main class="flex-grow-1 p-4">

<?php } else { ?>
<nav class="top py-3">
    <div class="container d-flex flex-wrap gap-3 align-items-center justify-content-between">
        <a class="brand" href="<?= $base ?>index.php"><span class="logo">LOGO</span>Photobooth</a>
        <div class="d-flex flex-wrap gap-4">
        <?php
        $menu = ['index.php'=>'Beranda', 'katalog.php'=>'Katalog', 'gallery.php'=>'Gallery',
            'booking.php'=>'Booking', 'history.php'=>'Riwayat'];
        foreach($menu as $file => $nama){ ?>
            <a class="brand <?= $here === $file ? 'border-bottom border-3' : '' ?>" href="<?= $base ?><?= $file ?>"><?= $nama ?></a>
        <?php } ?>
        </div>
        <div class="d-flex gap-2 align-items-center">
        <?php if($login){ ?>
            <a class="brand" href="<?= $base ?>dashboard.php"><?= htmlspecialchars($_SESSION['name']) ?></a>
            <a href="<?= $base ?>profile.php">Profil</a>
            <a class="btn btn-outline-secondary btn-sm" href="<?= $base ?>logout.php">Logout</a>
        <?php } else { ?>
            <a href="<?= $base ?>login.php">Masuk</a>
            <a href="<?= $base ?>register.php">Daftar</a>
        <?php } ?>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php } ?>