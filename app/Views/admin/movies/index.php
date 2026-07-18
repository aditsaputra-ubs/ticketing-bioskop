<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 fw-bold mb-1 text-white">Data Film</h1><p class="text-light mb-0">Kelola film yang akan ditayangkan.</p></div>
    <a class="btn btn-danger" href="<?= base_url('/admin/film/tambah') ?>">Tambah Film</a>
</div>
<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>Film</th><th>Kategori</th><th>Durasi</th><th>Rating</th><th width="180">Aksi</th></tr></thead>
<tbody>
<?php if (empty($movies)): ?>
<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada film.</td></tr>
<?php else: foreach ($movies as $movie): ?>
<tr>
<td><div class="fw-semibold"><?= esc($movie['title']) ?></div><div class="small text-muted"><?= esc(mb_strimwidth($movie['synopsis'],0,70,'...')) ?></div></td>
<td><?= esc($movie['category_name']) ?></td>
<td><?= esc($movie['duration_minutes']) ?> menit</td>
<td><?= esc($movie['age_rating']) ?></td>
<td>
<a class="btn btn-sm btn-outline-dark" href="<?= base_url('/admin/film/edit/' . $movie['id']) ?>">Edit</a>
<form class="d-inline" method="post" action="<?= base_url('/admin/film/hapus/' . $movie['id']) ?>">
<?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus film ini?">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
