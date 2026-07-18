<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
    <h1 class="display-6 fw-bold text-white">
    Dashboard Pelanggan
</h1>

<p class="text-light">
    Ringkasan aktivitas booking tiket Anda.
</p>
    </div>
    <a class="btn btn-danger" href="<?= base_url('/') ?>">Pesan Tiket</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted">Total Booking</div>
                <div class="display-6 fw-bold"><?= esc($totalBookings) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted">Menunggu</div>
                <div class="display-6 fw-bold text-warning"><?= esc($pendingBookings) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted">Dikonfirmasi</div>
                <div class="display-6 fw-bold text-success"><?= esc($confirmedBookings) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Booking Terbaru</h2>
        <a href="<?= base_url('/pelanggan/booking') ?>" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
            <tr>
                <th>Kode</th>
                <th>Film</th>
                <th>Jadwal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($recentBookings)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada booking.</td></tr>
            <?php else: ?>
                <?php foreach ($recentBookings as $booking): ?>
                    <?php
                    $statusClass = match ($booking['status']) {
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'warning',
                    };
                    ?>
                    <tr>
                        <td><a href="<?= base_url('/pelanggan/booking/' . $booking['id']) ?>"><?= esc($booking['booking_code']) ?></a></td>
                        <td><?= esc($booking['title']) ?></td>
                        <td><?= date('d M Y', strtotime($booking['show_date'])) ?>, <?= date('H:i', strtotime($booking['show_time'])) ?></td>
                        <td>Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></td>
                        <td><span class="badge text-bg-<?= $statusClass ?> badge-status"><?= esc($booking['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
