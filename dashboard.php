<?php
$role = 'customer';
include 'config/init.php';
include 'classes/Booking.php';
include 'includes/header.php';

$booking = new Booking($conn);
$r = $booking -> getRingkasan($booking -> getBooking($_SESSION['user_id']));
?>

<h1>Halo, <?= htmlspecialchars($_SESSION['name']) ?></h1>
<div class="row g-3">
    <div class="col-md-4"><div class="box">Total booking<h2><?= $r['total'] ?></h2></div></div>
    <div class="col-md-4"><div class="box">Menunggu verifikasi<h2><?= $r['pending'] ?></h2></div></div>
    <div class="col-md-4"><div class="box">Lunas<h2><?= $r['verified'] ?></h2></div></div>
</div>
<?php include 'includes/footer.php'; ?>