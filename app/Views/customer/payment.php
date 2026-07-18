<?php
$snapToken = $payment['snap_token'] ?? null;
$payUrl    = $payment['payment_url'] ?? null;
$payStatus = $payment['status'] ?? null;
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold">Pembayaran via Midtrans</h1>
                <p class="text-muted">Kode booking: <strong><?= esc($booking['booking_code']) ?></strong></p>

                <div class="alert alert-info">
                    <div class="fw-semibold"><?= esc($booking['title']) ?></div>
                    <div>Kursi: <?= esc(implode(', ', $booking['seats'])) ?></div>
                    <div>Total: <strong class="text-danger">Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></strong></div>
                </div>

                <?php if ($payStatus === 'verified'): ?>
                    <div class="alert alert-success">
                        <strong>Pembayaran sudah diverifikasi!</strong> Tiket Anda aktif.
                    </div>
                    <a class="btn btn-danger" href="<?= base_url('/pelanggan/booking/' . $booking['id']) ?>">Lihat Tiket</a>

                <?php elseif ($payStatus === 'pending' && $snapToken): ?>
                    <div class="alert alert-warning">
                        Pembayaran Anda sedang diproses. Klik tombol di bawah untuk melanjutkan pembayaran atau cek status.
                    </div>
                    <div class="d-flex gap-2">
                        <button id="pay-button" class="btn btn-danger btn-lg w-100">
                            Bayar Sekarang Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?>
                        </button>
                    </div>

                <?php elseif ($payStatus === 'rejected'): ?>
                    <div class="alert alert-danger">
                        Pembayaran gagal/kedaluwarsa. Silakan coba bayar ulang.
                    </div>
                    <button id="pay-button" class="btn btn-danger btn-lg w-100">
                        Bayar Ulang Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?>
                    </button>

                <?php else: ?>
                    <div class="alert alert-primary">
                        <strong>Bayar menggunakan Midtrans</strong><br>
                        Metode pembayaran: Transfer Bank (BCA, Mandiri, BNI, BRI), E-Wallet (GoPay, OVO, Dana, LinkAja), atau Kartu Kredit.
                    </div>
                    <button id="pay-button" class="btn btn-danger btn-lg w-100">
                        Bayar Sekarang Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?>
                    </button>
                <?php endif; ?>

                <div class="mt-3 d-flex justify-content-between">
                    <a class="btn btn-outline-secondary" href="<?= base_url('/pelanggan/booking/' . $booking['id']) ?>">Kembali ke Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $snapUrl = $midtransIsProduction ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com'; ?>
<?php if ($snapToken): ?>
<script src="<?= $snapUrl ?>/snap/snap.js" data-client-key="<?= esc($midtransClientKey) ?>"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function () {
    snap.pay('<?= esc($snapToken) ?>', {
        onSuccess: function (result) {
            window.location.href = '<?= base_url('/pelanggan/booking/' . $booking['id']) ?>';
        },
        onPending: function (result) {
            window.location.href = '<?= base_url('/pelanggan/booking/' . $booking['id']) ?>';
        },
        onError: function (result) {
            alert('Pembayaran gagal: ' + (result.status_message || 'Unknown error'));
        },
        onClose: function () {
            window.location.href = '<?= base_url('/pelanggan/booking/' . $booking['id']) ?>';
        }
    });
});
</script>
<?php elseif (!in_array($payStatus, ['verified', 'rejected'], true)): ?>
<script src="<?= $snapUrl ?>/snap/snap.js" data-client-key="<?= esc($midtransClientKey) ?>"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function () {
    fetch('<?= base_url('/pelanggan/pembayaran/snap/' . $booking['id']) ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' }
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        if (data.status && data.snap_token) {
            snap.pay(data.snap_token, {
                onSuccess: function (result) {
                    window.location.href = '<?= base_url('/pelanggan/booking/' . $booking['id']) ?>';
                },
                onPending: function (result) {
                    window.location.href = '<?= base_url('/pelanggan/booking/' . $booking['id']) ?>';
                },
                onError: function (result) {
                    alert('Pembayaran gagal: ' + (result.status_message || 'Unknown error'));
                },
                onClose: function () {
                    window.location.href = '<?= base_url('/pelanggan/booking/' . $booking['id']) ?>';
                }
            });
        } else {
            alert('Gagal membuat transaksi: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(function (err) {
        alert('Gagal menghubungi server.');
    });
});
</script>
<?php endif; ?>
