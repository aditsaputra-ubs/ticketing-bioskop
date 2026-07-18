<?php $editing = ! empty($item); ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
            <h1 class="h3 fw-bold"><?= esc($title) ?></h1>
            <form method="post" action="<?= base_url($editing ? '/admin/kategori/update/' . $item['id'] : '/admin/kategori/simpan') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input class="form-control" name="name" value="<?= esc(old('name', $item['name'] ?? '')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="description" rows="4"><?= esc(old('description', $item['description'] ?? '')) ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a class="btn btn-outline-secondary" href="<?= base_url('/admin/kategori') ?>">Kembali</a>
                    <button class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div></div>
    </div>
</div>
