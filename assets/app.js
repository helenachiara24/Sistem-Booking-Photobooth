$(document).ready(function() {
    if ($('#filter').length) {
        loadBooking();
    }

    $('#filter [name=q]').on('keyup', function() {
        loadBooking();
    });
});

function rupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

function loadBooking() {
    var admin = $('#filter').data('admin') == 1;

    $.getJSON($('#filter').data('url'), $('#filter').serialize(), function(data) {
        var status = { 'pending': 'Menunggu', 'verified': 'Lunas', 'rejected': 'Ditolak', 'belum bayar': 'Belum bayar' };
        var warna = { 'pending': 'warning', 'verified': 'success', 'rejected': 'danger', 'belum bayar': 'secondary' };
        var bulan = {};

        $('#rows').empty();
        $.each(data.rows, function(i, b) {
            var baris = $('<tr>');
            baris.append($('<td>').text(b.booking_code));
            if (admin) {
                baris.append($('<td>').text(b.customer));
            }
            baris.append($('<td>').text(b.booth));
            baris.append($('<td>').text(b.package));
            baris.append($('<td>').text(b.booking_date));
            baris.append($('<td>').text(rupiah(b.total_price)));
            if (!admin) {
                baris.append($('<td>').text(b.status));
            }

            var bayar = $('<td>');
            bayar.append($('<span>').addClass('badge text-bg-' + warna[b.payment]).text(status[b.payment]));
            if (admin && b.payment == 'pending') {
                bayar.append(' <button class="btn btn-sm btn-outline-secondary btn-verify" id="verify-' + b.pay_id + '">Verifikasi</button>');
            }
            baris.append(bayar);
            $('#rows').append(baris);

            if (b.payment == 'verified') {
                var key = b.booking_date.substring(0, 7);
                bulan[key] = (bulan[key] || 0) + Number(b.total_price);
            }
        });

        if (data.rows.length == 0) {
            $('#rows').html('<tr><td colspan="7">Belum ada booking yang cocok.</td></tr>');
        }

        $('#s-total').text(data.summary.total);
        $('#s-pending').text(data.summary.pending);
        $('#s-verified').text(data.summary.verified);
        $('#s-income').text(rupiah(data.summary.income));

        // grafik pendapatan 6 bulan terakhir
        var tertinggi = Math.max(1, ...Object.values(bulan));
        $('#chart').empty();
        $.each(Object.keys(bulan).sort().slice(-6), function(i, key) {
            var batang = $('<div>').css('height', (bulan[key] / tertinggi * 80) + '%').attr('title', rupiah(bulan[key]));
            batang.append($('<small>').text(key.substring(5) + '/' + key.substring(2, 4)));
            $('#chart').append(batang);
        });
    }).fail(function() {
        $('#rows').html('<tr><td colspan="7">Gagal memuat data.</td></tr>');
    });
}

$('#filter').on('submit', function(e) {
    e.preventDefault();
    loadBooking();
});

$(document).on('click', '.btn-verify', function() {
    var id = $(this).attr('id').replace('verify-', '');
    var url = $('#filter').data('url').replace('bookings', 'verify');
    $.post(url, { id: id }, function() {
        loadBooking();
    }).fail(function() {
        alert('Verifikasi gagal.');
    });
});

$('.toggle').on('click', function() {
    if ($('#pw').attr('type') == 'password') {
        $('#pw').attr('type', 'text');
        $(this).text('Sembunyikan');
    } else {
        $('#pw').attr('type', 'password');
        $(this).text('Tampilkan');
    }
});

$('#forgot').on('click', function(e) {
    e.preventDefault();
    alert('Silakan hubungi admin untuk reset password.');
});

$('#regForm').on('submit', function(e) {
    if ($('[name=password]').val() != $('[name=confirm]').val()) {
        e.preventDefault();
        alert('Konfirmasi password tidak sama.');
    }
});