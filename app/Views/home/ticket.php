<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="ticket-box text-center">
            <div class="text-uppercase text-muted small mb-2">CinemaTix E-Ticket (Valid)</div>
            <h2 class="display-6 fw-bold mb-3"><?= esc($booking['title']) ?></h2>

            <?php if (!empty($booking['poster_url'])): ?>
                <img src="<?= esc($booking['poster_url']) ?>" alt="<?= esc($booking['title']) ?>" style="max-height:200px;border-radius:12px;margin-bottom:1rem;">
            <?php endif; ?>

            <div class="row g-3 text-start">
                <div class="col-6">
                    <div class="small text-muted">Pelanggan</div>
                    <div class="fw-semibold"><?= esc($booking['customer_name']) ?></div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Kode Booking</div>
                    <div class="fw-semibold"><?= esc($booking['booking_code']) ?></div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Tanggal</div>
                    <div class="fw-semibold"><?= date('d M Y', strtotime($booking['show_date'])) ?></div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Jam</div>
                    <div class="fw-semibold"><?= date('H:i', strtotime($booking['show_time'])) ?> WIB</div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Theater</div>
                    <div class="fw-semibold"><?= esc($booking['theater_name']) ?></div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Jumlah Tiket</div>
                    <div class="fw-semibold"><?= esc($booking['total_tickets']) ?></div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a class="btn btn-outline-light" href="<?= base_url('/') ?>">Kembali ke Beranda</a>
        </div>
    </div>
</div>
