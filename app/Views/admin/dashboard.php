<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
    <h1 class="h3 fw-bold mb-1 text-white">Dashboard Admin</h1>
    <p class="text-light mb-0">Ringkasan pengelolaan sistem ticketing bioskop.</p>
    </div>
    <a href="<?= base_url('/admin/laporan') ?>" class="btn btn-dark">Lihat Laporan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted">Film</div><div class="display-6 fw-bold"><?= esc($totalMovies) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted">Theater</div><div class="display-6 fw-bold"><?= esc($totalTheaters) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted">Booking</div><div class="display-6 fw-bold"><?= esc($totalBookings) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted">Pembayaran Pending</div><div class="display-6 fw-bold text-warning"><?= esc($pendingPayments) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted">Booking Terkonfirmasi</div><div class="display-6 fw-bold text-success"><?= esc($confirmedBookings) ?></div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted">Total Pendapatan</div><div class="display-6 fw-bold text-danger">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><a class="btn btn-outline-light w-100 py-3" href="<?= base_url('/admin/film') ?>">Kelola Film</a></div>
    <div class="col-6 col-md-3"><a class="btn btn-outline-light w-100 py-3" href="<?= base_url('/admin/jadwal') ?>">Kelola Jadwal</a></div>
    <div class="col-6 col-md-3"><a class="btn btn-outline-light w-100 py-3" href="<?= base_url('/admin/booking') ?>">Kelola Booking</a></div>
    <div class="col-6 col-md-3"><a class="btn btn-outline-danger w-100 py-3" href="<?= base_url('/admin/pembayaran') ?>">Verifikasi Bayar</a></div>
</div>

<div class="table-card">
    <div class="p-3 border-bottom"><h2 class="h5 mb-0">Booking Terbaru</h2></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr><th>Kode</th><th>Pelanggan</th><th>Film</th><th>Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php if (empty($recentBookings)): ?>
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada booking.</td></tr>
            <?php else: ?>
                <?php foreach ($recentBookings as $booking): ?>
                    <tr>
                        <td><?= esc($booking['booking_code']) ?></td>
                        <td><?= esc($booking['customer_name']) ?></td>
                        <td><?= esc($booking['title']) ?></td>
                        <td>Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></td>
                        <td><?= esc($booking['status']) ?></td>
                        <td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('/admin/booking/' . $booking['id']) ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
