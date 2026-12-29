<?php $adm = $_SESSION['role'] === 'admin'; ?>
<form id="filter" class="row g-2 mb-3 align-items-end" data-url="<?= $base ?? '' ?>ajax/bookings.php" data-admin="<?= (int)$adm ?>">
    <label class="col-6 col-md-2">Dari tanggal<input type="date" name="from" class="form-control"></label>
    <label class="col-6 col-md-2">Sampai tanggal<input type="date" name="to" class="form-control"></label>
    <label class="col-md-6">Cari <?= $adm ? 'nama customer / ' : '' ?>no. booking<input name="q" class="form-control" placeholder="Ketik untuk mencari..."></label>
    <div class="col-md-2"><button class="btn btn-pink w-100">Terapkan</button></div>
</form>
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>No. Booking</th>
                <?= $adm ? '<th>Customer</th>' : '' ?>
                <th>Photobooth</th>
                <th>Paket</th>
                <th>Tanggal</th>
                <th>Total</th>
                <?= $adm ? '' : '<th>Status booking</th>' ?>
                <th>Status bayar</th>
            </tr>
        </thead>
        <tbody id="rows"></tbody>
    </table>
</div>