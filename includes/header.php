<?php $role=$_SESSION['role']??null;
$layout=!empty($authPage)?'auth':($role==='admin'?'admin':'top');
$here=basename($_SERVER['SCRIPT_NAME']);
$logout='<form method="post" action="'.BASE.'logout.php">'.csrf().'<button class="btn btn-outline-secondary btn-sm">Logout</button></form>'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title??'Sistem Booking Photobooth')?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
<link href="<?=BASE?>assets/style.css" rel="stylesheet">
<link href="<?=BASE?>assets/style.css" rel="stylesheet">
</head><body>
<?php if($layout==='auth'): ?>
<div class="auth-wrap"><section class="auth-side"><span class="logo">LOGO</span><h1>Sistem Booking Photobooth</h1>
<p>Pesan photobooth untuk acaramu dengan mudah,<br>pilih paket, jadwal, dan bayar dalam satu tempat.</p>
<div class="illu">Ilustrasi / foto photobooth</div></section><main class="auth-main"><div class="auth box">
<?php elseif($layout==='admin'): ?>
<div class="admin-wrap"><aside class="side"><span class="brand mb-3"><span class="logo">LOGO</span>Photobooth<br>Admin</span>
<?php foreach(['dashboard.php'=>'Dashboard','kelola.php'=>'Kelola Data','jadwal.php'=>'Jadwal','booking.php'=>'Booking','pembayaran.php'=>'Pembayaran','laporan.php'=>'Laporan'] as $h=>$t)
 echo '<a class="item'.($here===$h?' active':'').'" href="'.BASE.'admin/'.$h.'">'.$t.'</a>';
echo $logout; ?></aside><main class="flex-grow-1 p-4" style="min-width:0">
<?php else: ?>
<nav class="top py-3"><div class="container d-flex flex-wrap gap-3 align-items-center justify-content-between">
<a class="brand" href="<?=BASE?>index.php"><span class="logo">LOGO</span>Photobooth</a>
<div class="d-flex flex-wrap gap-4"><?php foreach(['index.php'=>'Beranda','katalog.php'=>'Katalog','gallery.php'=>'Gallery','booking.php'=>'Booking','history.php'=>'Riwayat'] as $h=>$t)
 echo '<a class="brand'.($here===$h?' border-bottom border-3':'').'" href="'.BASE.$h.'">'.$t.'</a>'; ?></div>
<div class="d-flex gap-2 align-items-center"><?php if($role): ?><a class="brand" href="<?=BASE?>dashboard.php"><?=e($_SESSION['name'])?></a><a href="<?=BASE?>profile.php">Profil</a><?=$logout?>
<?php else: ?><a href="<?=BASE?>login.php">Masuk</a><a href="<?=BASE?>register.php">Daftar</a><?php endif; ?></div></div></nav><main class="container py-4">
<?php endif; if(!empty($msg)) echo '<div class="alert alert-'.($ok??false?'success':'danger').'">'.e($msg).'</div>'; ?>