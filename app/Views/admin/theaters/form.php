<?php $editing = ! empty($item); ?>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
<h1 class="h3 fw-bold"><?= esc($title) ?></h1>
<form method="post" action="<?= base_url($editing ? '/admin/theater/update/' . $item['id'] : '/admin/theater/simpan') ?>">
<?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Nama Theater</label>
<input class="form-control" name="name" value="<?= esc(old('name', $item['name'] ?? '')) ?>" required></div>
<div class="mb-3"><label class="form-label">Jumlah Kursi</label>
<input class="form-control" type="number" min="10" max="200" name="total_seats" value="<?= esc(old('total_seats', $item['total_seats'] ?? 40)) ?>" required>
<div class="form-text">Kursi otomatis diberi kode A1, A2, dan seterusnya.</div></div>
<div class="d-flex justify-content-between"><a class="btn btn-outline-secondary" href="<?= base_url('/admin/theater') ?>">Kembali</a><button class="btn btn-danger">Simpan</button></div>
</form>
</div></div>
</div></div>
