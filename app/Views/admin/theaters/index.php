<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 fw-bold mb-1 text-white">Data Theater</h1><p class="text-white mb-0">Kelola studio dan jumlah kursi.</p></div>
    <a class="btn btn-danger" href="<?= base_url('/admin/theater/tambah') ?>">Tambah Theater</a>
</div>
<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>#</th><th>Nama Theater</th><th>Jumlah Kursi</th><th width="180">Aksi</th></tr></thead>
<tbody>
<?php if (empty($theaters)): ?>
<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada theater.</td></tr>
<?php else: foreach ($theaters as $i => $theater): ?>
<tr>
<td><?= $i + 1 ?></td>
<td class="fw-semibold"><?= esc($theater['name']) ?></td>
<td><?= esc($theater['total_seats']) ?></td>
<td>
<a class="btn btn-sm btn-outline-dark" href="<?= base_url('/admin/theater/edit/' . $theater['id']) ?>">Edit</a>
<form class="d-inline" method="post" action="<?= base_url('/admin/theater/hapus/' . $theater['id']) ?>">
<?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus theater ini?">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
