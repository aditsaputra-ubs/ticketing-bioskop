<?php $editing = ! empty($item); ?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
<h1 class="h3 fw-bold"><?= esc($title) ?></h1>
<form method="post" action="<?= base_url($editing ? '/admin/jadwal/update/' . $item['id'] : '/admin/jadwal/simpan') ?>">
<?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Film</label><select class="form-select" name="movie_id" required><option value="">Pilih film</option>
<?php foreach ($movies as $movie): $selected=(string) old('movie_id',$item['movie_id']??'')===(string)$movie['id']; ?>
<option value="<?= $movie['id'] ?>" <?= $selected?'selected':'' ?>><?= esc($movie['title']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Theater</label><select class="form-select" name="theater_id" required><option value="">Pilih theater</option>
<?php foreach ($theaters as $theater): $selected=(string) old('theater_id',$item['theater_id']??'')===(string)$theater['id']; ?>
<option value="<?= $theater['id'] ?>" <?= $selected?'selected':'' ?>><?= esc($theater['name']) ?> (<?= esc($theater['total_seats']) ?> kursi)</option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="show_date" value="<?= esc(old('show_date',$item['show_date']??date('Y-m-d'))) ?>" required></div>
<div class="col-md-4"><label class="form-label">Jam</label><input class="form-control" type="time" name="show_time" value="<?= esc(old('show_time',isset($item['show_time'])?substr($item['show_time'],0,5):'19:00')) ?>" required></div>
<div class="col-md-4"><label class="form-label">Harga Tiket</label><input class="form-control" type="number" min="1" step="1000" name="price" value="<?= esc(old('price',$item['price']??50000)) ?>" required></div>
</div>
<div class="d-flex justify-content-between mt-4"><a class="btn btn-outline-secondary" href="<?= base_url('/admin/jadwal') ?>">Kembali</a><button class="btn btn-danger">Simpan</button></div>
</form>
</div></div>
</div></div>
