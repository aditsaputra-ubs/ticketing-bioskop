<div class="mb-4">
    <h1 class="h3 fw-bold text-white">Hasil Pencarian: <?= esc($keyword) ?></h1>
</div>

<?php if (empty($movies)): ?>
    <div class="alert alert-info">Tidak ditemukan film dengan kata kunci "<?= esc($keyword) ?>".</div>
    <a class="btn btn-outline-light" href="<?= base_url('/') ?>">Kembali ke Beranda</a>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($movies as $movie): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card movie-card">
                    <?php if (! empty($movie['poster_url'])): ?>
                        <img src="<?= esc($movie['poster_url']) ?>" alt="<?= esc($movie['title']) ?>">
                    <?php else: ?>
                        <div class="poster-placeholder"><?= esc($movie['title']) ?></div>
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge text-bg-danger mb-2"><?= esc($movie['category_name']) ?></span>
                        <h3 class="h5"><?= esc($movie['title']) ?></h3>
                        <p class="small text-muted"><?= esc($movie['duration_minutes']) ?> menit &middot; <?= esc($movie['age_rating']) ?></p>
                        <a class="btn btn-outline-dark w-100" href="<?= base_url('/film/' . $movie['id']) ?>">Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
