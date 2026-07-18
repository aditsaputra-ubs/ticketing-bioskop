<div class="d-flex justify-content-between align-items-center mb-4">
<div><h1 class="h3 fw-bold mb-1 text-white">Jadwal Tayang</h1><p class="text-light mb-0">Atur film, theater, tanggal, jam, dan harga.</p></div>
<a class="btn btn-danger" href="<?= base_url('/admin/jadwal/tambah') ?>">Tambah Jadwal</a>
</div>
<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>Film</th><th>Theater</th><th>Tanggal</th><th>Jam</th><th>Harga</th><th width="180">Aksi</th></tr></thead>
<tbody>
<?php if (empty($schedules)): ?><tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jadwal.</td></tr>
<?php else: foreach ($schedules as $schedule): ?>
<tr>
<td class="fw-semibold"><?= esc($schedule['title']) ?></td>
<td><?= esc($schedule['theater_name']) ?></td>
<td><?= date('d M Y', strtotime($schedule['show_date'])) ?></td>
<td><?= date('H:i', strtotime($schedule['show_time'])) ?> WIB</td>
<td>Rp <?= number_format($schedule['price'],0,',','.') ?></td>
<td>
<a class="btn btn-sm btn-outline-dark" href="<?= base_url('/admin/jadwal/edit/' . $schedule['id']) ?>">Edit</a>
<form class="d-inline" method="post" action="<?= base_url('/admin/jadwal/hapus/' . $schedule['id']) ?>">
<?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus jadwal ini?">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
