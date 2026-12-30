<?php
$base = '../';
$role = 'admin';
include '../config/init.php';
include '../includes/header.php';
?>
<h1>Dashboard admin</h1>
<div class="row g-3 my-2">
    <div class="col-6 col-md-3"><div class="box h-100">Jumlah booking<h2 class="h4" id="s-total">0</h2></div></div>
    <div class="col-6 col-md-3"><div class="box h-100">Bayar menunggu<h2 class="h4" id="s-pending">0</h2></div></div>
    <div class="col-6 col-md-3"><div class="box h-100">Bayar terverifikasi<h2 class="h4" id="s-verified">0</h2></div></div>
    <div class="col-6 col-md-3"><div class="box h-100">Total pendapatan<h2 class="h4" id="s-income">0</h2></div></div>
</div>
<?php
include '../includes/table.php';
include '../includes/footer.php';
?>