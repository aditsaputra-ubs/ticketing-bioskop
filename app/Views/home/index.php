<section class="hero">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge text-bg-warning mb-3">Booking Tiket Bioskop Online</span>
            <h1 class="display-5 fw-bold">Temukan Film Favoritmu, Pesan Tiket Tanpa Ribet.</h1>
            <p class="lead text-white-50 mb-0">
            Booking tiket bioskop jadi lebih cepat. Pilih film, pilih kursi, dan bayar, lalu tinggal siap berangkat.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <?php if (! session()->get('user_id')): ?>
                <a href="<?= base_url('/register') ?>" class="btn btn-warning btn-lg">Mulai Booking</a>
            <?php elseif (session()->get('role') === 'customer'): ?>
                <a href="<?= base_url('/pelanggan') ?>" class="btn btn-warning btn-lg">Buka Dashboard</a>
            <?php else: ?>
                <a href="<?= base_url('/admin') ?>" class="btn btn-warning btn-lg">Buka Admin</a>
            <?php endif; ?>
        </div>
    </div>

    <form class="row g-2 mt-4" method="get" action="<?= base_url('/film/cari') ?>">
        <div class="col-md-8 col-lg-6">
            <input class="form-control form-control-lg" type="text" name="q" placeholder="Cari film favoritmu...">
        </div>
        <div class="col-auto">
            <button class="btn btn-danger btn-lg">Cari</button>
        </div>
    </form>
</section>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h3 mb-1 text-white">Jadwal Tayang</h2>
        <p class="text-white mb-0">Daftar film yang dapat dipesan.</p>
    </div>
</div>

<?php if (empty($schedules)): ?>
    <div class="alert alert-info">Belum ada jadwal tayang yang tersedia.</div>
<?php else: ?>
    <div class="row g-4" id="schedule-list">
        <?php foreach ($schedules as $schedule): ?>
            <div class="col-md-6 col-lg-4 schedule-item">
                <div class="card movie-card">
                    <?php if (! empty($schedule['poster_url'])): ?>
                        <img src="<?= esc($schedule['poster_url']) ?>" alt="<?= esc($schedule['title']) ?>">
                    <?php else: ?>
                        <div class="poster-placeholder"><?= esc($schedule['title']) ?></div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <span class="badge text-bg-danger"><?= esc($schedule['category_name']) ?></span>
                            <span class="badge text-bg-secondary"><?= esc($schedule['age_rating']) ?></span>
                        </div>
                        <h3 class="h5"><?= esc($schedule['title']) ?></h3>
                        <p class="text-muted small">
                            <?= esc($schedule['duration_minutes']) ?> menit &middot; <?= esc($schedule['theater_name']) ?>
                        </p>
                        <p class="small flex-grow-1">
                            <?= esc(mb_strimwidth($schedule['synopsis'], 0, 120, '...')) ?>
                        </p>

                        <div class="schedule-pill mb-3">
                            <div class="fw-semibold"><?= date('d M Y', strtotime($schedule['show_date'])) ?></div>
                            <div><?= date('H:i', strtotime($schedule['show_time'])) ?> WIB</div>
                            <div class="text-danger fw-bold mt-1">Rp <?= number_format($schedule['price'], 0, ',', '.') ?></div>
                        </div>

                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-dark w-50" href="<?= base_url('/film/' . $schedule['movie_id']) ?>">Detail</a>
                            <?php if (session()->get('role') === 'customer'): ?>
                                <a class="btn btn-danger w-50" href="<?= base_url('/pelanggan/booking/buat/' . $schedule['id']) ?>">Pesan</a>
                            <?php elseif (! session()->get('user_id')): ?>
                                <a class="btn btn-danger w-50" href="<?= base_url('/login') ?>">Login</a>
                            <?php else: ?>
                                <button class="btn btn-secondary w-50" disabled>Admin</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
