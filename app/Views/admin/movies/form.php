<?php $editing = ! empty($item); ?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
<h1 class="h3 fw-bold"><?= esc($title) ?></h1>
<form method="post" action="<?= base_url($editing ? '/admin/film/update/' . $item['id'] : '/admin/film/simpan') ?>">
<?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Judul Film</label>
<input class="form-control" name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Kategori</label>
<select class="form-select" name="category_id" required><option value="">Pilih kategori</option>
<?php foreach ($categories as $category): $selected = (string) old('category_id', $item['category_id'] ?? '') === (string) $category['id']; ?>
<option value="<?= $category['id'] ?>" <?= $selected ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
<?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Durasi (menit)</label>
<input class="form-control" type="number" min="30" max="400" name="duration_minutes" value="<?= esc(old('duration_minutes', $item['duration_minutes'] ?? 120)) ?>" required></div>
<div class="col-md-6"><label class="form-label">Rating Usia</label>
<input class="form-control" name="age_rating" placeholder="Contoh: SU, 13+, 17+" value="<?= esc(old('age_rating', $item['age_rating'] ?? '13+')) ?>" required></div>
<div class="col-12"><label class="form-label">URL Poster</label>
<input class="form-control" type="url" name="poster_url" value="<?= esc(old('poster_url', $item['poster_url'] ?? '')) ?>">
<div class="form-text">Boleh dikosongkan. Masukkan alamat gambar poster jika ada.</div></div>
<div class="col-12"><label class="form-label">Sinopsis</label>
<textarea class="form-control" rows="6" name="synopsis" required><?= esc(old('synopsis', $item['synopsis'] ?? '')) ?></textarea></div>
</div>
<div class="d-flex justify-content-between mt-4"><a class="btn btn-outline-secondary" href="<?= base_url('/admin/film') ?>">Kembali</a><button class="btn btn-danger">Simpan</button></div>
</form>
</div></div>
</div></div>
