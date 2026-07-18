<?php
$statusClass = match ($booking['status']) {
    'confirmed' => 'success',
    'cancelled' => 'danger',
    default => 'warning',
};
$paymentClass = match ($booking['payment_status'] ?? '') {
    'verified' => 'success',
    'rejected' => 'danger',
    'pending' => 'warning',
    'waiting' => 'info',
    default => 'secondary',
};
$qrData = base_url('/tiket/' . $booking['booking_code']);
?>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <h1 class="h3 fw-bold mb-1 text-white">Detail Booking</h1>
        <p class="text-white mb-0"><?= esc($booking['booking_code']) ?></p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-dark">Cetak Tiket</button>
        <a href="<?= base_url('/pelanggan/booking') ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="ticket-box">
    <div class="row g-4">
        <div class="col-md-8">
            <div class="text-uppercase text-muted small">CinemaTix E-Ticket</div>
            <h2 class="display-6 fw-bold"><?= esc($booking['title']) ?></h2>
            <div class="row g-3 mt-1">
                <div class="col-sm-6">
                    <div class="small text-muted">Tanggal</div>
                    <div class="fw-semibold"><?= date('d M Y', strtotime($booking['show_date'])) ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="small text-muted">Jam</div>
                    <div class="fw-semibold"><?= date('H:i', strtotime($booking['show_time'])) ?> WIB</div>
                </div>
                <div class="col-sm-6">
                    <div class="small text-muted">Theater</div>
                    <div class="fw-semibold"><?= esc($booking['theater_name']) ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="small text-muted">Kursi</div>
                    <div class="fw-semibold"><?= esc(implode(', ', $booking['seats'])) ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="small text-muted">Nama Pelanggan</div>
                    <div class="fw-semibold"><?= esc($booking['customer_name']) ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="small text-muted">Kode Booking</div>
                    <div class="fw-semibold"><?= esc($booking['booking_code']) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 border-start">
            <div class="small text-muted">Jumlah Tiket</div>
            <div class="h4"><?= esc($booking['total_tickets']) ?></div>

            <div class="small text-muted mt-3">Total Pembayaran</div>
            <div class="h3 text-danger">Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></div>

            <div class="small text-muted mt-3">Status Booking</div>
            <span class="badge text-bg-<?= $statusClass ?> fs-6"><?= esc($booking['status']) ?></span>

            <div class="small text-muted mt-3">Status Pembayaran</div>
            <span class="badge text-bg-<?= $paymentClass ?> fs-6"><?= esc($booking['payment_status'] ?: 'belum bayar') ?></span>

            <?php if ($booking['status'] === 'confirmed'): ?>
            <div class="mt-3 text-center">
                <div class="small text-muted mb-1">QR Code Tiket</div>
                <div id="qrcode"></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mt-4 no-print">
    <div class="card-body">
        <h2 class="h5">Pembayaran</h2>
        <?php if (!empty($booking['payment_method']) && payment_method_label($booking['payment_method']) !== '-'): ?>
            <p class="text-muted mb-3">Metode: <strong><?= payment_method_label($booking['payment_method']) ?></strong></p>
        <?php endif; ?>
        <?php if ($booking['status'] === 'cancelled'): ?>
            <div class="alert alert-danger mb-0">Booking telah dibatalkan.</div>
        <?php elseif (($booking['payment_status'] ?? '') === 'verified'): ?>
            <div class="alert alert-success mb-0">Pembayaran sudah diverifikasi. Tiket dapat digunakan.</div>
        <?php elseif (($booking['payment_status'] ?? '') === 'waiting'): ?>
            <div class="alert alert-info mb-0">Pembayaran diterima. Menunggu verifikasi admin.</div>
        <?php elseif (($booking['payment_status'] ?? '') === 'pending'): ?>
            <div class="alert alert-warning mb-3">Pembayaran sedang diproses oleh Midtrans.</div>
            <a class="btn btn-danger" href="<?= base_url('/pelanggan/pembayaran/' . $booking['id']) ?>">Lanjutkan Pembayaran</a>
        <?php elseif (($booking['payment_status'] ?? '') === 'rejected'): ?>
            <div class="alert alert-danger mb-3">Pembayaran gagal. Silakan coba lagi.</div>
            <a class="btn btn-danger" href="<?= base_url('/pelanggan/pembayaran/' . $booking['id']) ?>">Bayar Ulang</a>
        <?php else: ?>
            <p class="text-muted">Silakan selesaikan pembayaran melalui Midtrans.</p>
            <a class="btn btn-danger" href="<?= base_url('/pelanggan/pembayaran/' . $booking['id']) ?>">Bayar Sekarang</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($booking['status'] === 'confirmed'): ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qrcode'), {
    text: '<?= esc($qrData) ?>',
    width: 100,
    height: 100,
});
</script>
<?php endif; ?>

<?php if (in_array($booking['payment_status'] ?? '', ['pending', 'waiting', ''], true) && !in_array($booking['status'], ['cancelled', 'confirmed'], true)): ?>
<script>
function cekPembayaran() {
    var btn = document.getElementById('cek-status-btn');
    if (btn) { btn.disabled = true; btn.textContent = 'Mengecek...'; }

    fetch('<?= base_url('/pelanggan/pembayaran/cek/' . $booking['id']) ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        }
    })
    .then(function (r) { return r.json(); })
    .then(function (d) {
        if (d.status) {
            location.reload();
        } else {
            if (btn) { btn.disabled = false; btn.textContent = 'Cek Status Pembayaran'; }
        }
    })
    .catch(function () {
        if (btn) { btn.disabled = false; btn.textContent = 'Cek Status Pembayaran'; }
    });
}
</script>
<button id="cek-status-btn" class="btn btn-outline-info mt-2" onclick="cekPembayaran()">Cek Status Pembayaran</button>
<?php endif; ?>
