<?php require '../config/init.php';$auth->require('admin');
include '../includes/header.php'; ?>
<h1>Dashboard admin</h1><div class="row g-3 my-2">
<?php foreach(['total'=>'Jumlah booking','pending'=>'Bayar menunggu','verified'=>'Bayar terverifikasi','income'=>'Total pendapatan'] as $k=>$l): ?>
<div class="col-6 col-md-3"><div class="box h-100"><div><?=$l?></div><h2 class="h4" id="s-<?=$k?>">0</h2></div></div><?php endforeach; ?></div>
<?php include '../includes/table.php';include '../includes/footer.php';