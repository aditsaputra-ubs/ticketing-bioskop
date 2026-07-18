<div class="d-flex justify-content-between align-items-center mb-4 no-print">
<div><h1 class="h3 fw-bold mb-1 text-white">Laporan Booking</h1><p class="text-white mb-0">Rekap transaksi berdasarkan periode.</p></div>
<button class="btn btn-dark" onclick="window.print()">Cetak Laporan</button>
</div>

<form class="card border-0 shadow-sm rounded-4 mb-4 no-print" method="get" action="<?= base_url('/admin/laporan') ?>">
<div class="card-body">
<div class="row g-3 align-items-end">
<div class="col-md-4"><label class="form-label">Dari Tanggal</label><input class="form-control" type="date" name="from" value="<?= esc($from) ?>"></div>
<div class="col-md-4"><label class="form-label">Sampai Tanggal</label><input class="form-control" type="date" name="to" value="<?= esc($to) ?>"></div>
<div class="col-md-4"><button class="btn btn-danger w-100">Tampilkan</button></div>
</div>
</div>
</form>

<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted">Periode</div><div class="h5 mb-0"><?= date('d M Y',strtotime($from)) ?> - <?= date('d M Y',strtotime($to)) ?></div></div></div></div>
<div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted">Booking Dikonfirmasi</div><div class="display-6 fw-bold text-success"><?= esc($confirmed) ?></div></div></div></div>
<div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-muted">Pendapatan</div><div class="h3 fw-bold text-danger">Rp <?= number_format($totalRevenue,0,',','.') ?></div></div></div></div>
</div>

<div class="table-card">
<div class="p-3 border-bottom"><h2 class="h5 mb-0">Rincian Transaksi</h2></div>
<div class="table-responsive">
<table class="table table-bordered align-middle mb-0">
<thead class="table-light"><tr><th>Tanggal Booking</th><th>Kode</th><th>Pelanggan</th><th>Film</th><th>Jadwal</th><th>Total</th><th>Status</th></tr></thead>
<tbody>
<?php if(empty($bookings)): ?><tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data pada periode ini.</td></tr>
<?php else: foreach($bookings as $booking): ?>
<tr>
<td><?= date('d M Y H:i',strtotime($booking['created_at'])) ?></td>
<td><?= esc($booking['booking_code']) ?></td>
<td><?= esc($booking['customer_name']) ?></td>
<td><?= esc($booking['title']) ?><div class="small text-muted"><?= esc($booking['theater_name']) ?></div></td>
<td><?= date('d M Y',strtotime($booking['show_date'])) ?> <?= date('H:i',strtotime($booking['show_time'])) ?></td>
<td>Rp <?= number_format($booking['total_amount'],0,',','.') ?></td>
<td><?= esc($booking['status']) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
