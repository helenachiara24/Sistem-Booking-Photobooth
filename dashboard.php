<?php require 'config/init.php';$auth->require('customer');
$rows=$booking->search((int)$_SESSION['user_id']);$s=$booking->summary($rows);
include 'includes/header.php'; ?>
<h1>Halo, <?=e($_SESSION['name'])?></h1><div class="row g-3 my-2">
<?php foreach(['Total booking'=>$s['total'],'Pembayaran diperiksa'=>$s['pending'],'Pembayaran terverifikasi'=>$s['verified']] as $l=>$v): ?>
<div class="col-md-4"><div class="box"><div><?=$l?></div><h2><?=$v?></h2></div></div><?php endforeach; ?></div>
<a class="btn btn-pink" href="booking.php">Buat booking</a> <a class="btn btn-link" href="history.php">Lihat riwayat</a>
<?php include 'includes/footer.php';