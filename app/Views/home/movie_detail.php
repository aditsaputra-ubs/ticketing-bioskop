<div class="row g-4">
    <div class="col-md-4">
        <?php if (! empty($movie['poster_url'])): ?>
            <img class="img-fluid rounded-4 shadow-sm w-100"
                 style="max-height:540px;object-fit:cover"
                 src="<?= esc($movie['poster_url']) ?>"
                 alt="<?= esc($movie['title']) ?>">
        <?php else: ?>
            <div class="poster-placeholder rounded-4"><?= esc($movie['title']) ?></div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">

        <span class="badge text-bg-danger mb-2">
            <?= esc($movie['category_name']) ?>
        </span>

        <h1 class="display-6 fw-bold text-white">
            <?= esc($movie['title']) ?>
        </h1>

        <p class="text-light">
            <?= esc($movie['duration_minutes']) ?> menit &middot;
            Rating usia <?= esc($movie['age_rating']) ?>
        </p>

        <h2 class="h5 mt-4 text-white">
            Sinopsis
        </h2>

        <p class="lh-lg text-light">
            <?= nl2br(esc($movie['synopsis'])) ?>
        </p>

        <h2 class="h5 mt-4 text-white">
            Pilih Jadwal
        </h2>

        <?php if (empty($schedules)): ?>
            <div class="alert alert-info">
                Belum ada jadwal tayang untuk film ini.
            </div>
        <?php else: ?>

            <div class="row g-3">

                <?php foreach ($schedules as $schedule): ?>

                    <div class="col-md-6">

                        <div class="schedule-pill h-100">

                            <div class="fw-bold text-white">
                                <?= date('d M Y', strtotime($schedule['show_date'])) ?>
                            </div>

                            <div class="text-light">
                                <?= date('H:i', strtotime($schedule['show_time'])) ?> WIB
                            </div>

                            <div class="small text-light">
                                <?= esc($schedule['theater_name']) ?>
                            </div>

                            <div class="fw-bold text-warning mt-2">
                                Rp <?= number_format($schedule['price'],0,',','.') ?>
                            </div>

                            <?php if (session()->get('role') === 'customer'): ?>

                                <a class="btn btn-danger btn-sm mt-3"
                                   href="<?= base_url('/pelanggan/booking/buat/'.$schedule['id']) ?>">
                                    Pilih Kursi
                                </a>

                            <?php elseif (! session()->get('user_id')): ?>

                                <a class="btn btn-light btn-sm mt-3"
                                   href="<?= base_url('/login') ?>">
                                    Login untuk Booking
                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</div>