<?php
include 'config/init.php';
include 'includes/header.php';
$datas = $conn->query("SELECT * FROM packages ORDER BY price LIMIT 3")->fetchAll();
?>
<section class="row align-items-center g-5 py-4">
    <div class="col-md-7">
        <h1 class="display-4">Booking photobooth buat acaramu</h1>
        <p class="lead">Pilih booth dan paket, tentukan jadwal, lalu pantau pesananmu dari satu tempat.</p>
        <a class="btn btn-pink btn-lg" href="register.php">Daftar dan booking</a>
        <a class="btn btn-link" href="katalog.php">Lihat katalog</a>
    </div>
    <div class="col-md-5"><div class="illu">Ilustrasi / foto photobooth</div></div>
</section>

<h2 class="mt-5">Pilihan paket</h2>
<div class="row g-3">
<?php foreach($datas as $data){ ?>
    <div class="col-md-4">
        <div class="box h-100">
            <h3 class="h5"><?= htmlspecialchars($data['name']) ?></h3>
            <p><strong>Rp <?= number_format($data['price'],0,',','.') ?></strong> / <?= $data['duration'] ?> jam</p>
            <p><?= htmlspecialchars($data['facilities'] ?? '') ?></p>
        </div>
    </div>
<?php } ?>
<?php if(!$datas){ ?><p>Paket belum tersedia.</p><?php } ?>
</div>
<?php include 'includes/footer.php'; ?>