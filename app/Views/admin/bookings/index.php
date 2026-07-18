<div class="d-flex justify-content-between align-items-center mb-4">
<div><h1 class="h3 fw-bold mb-1 text-white">Data Booking</h1><p class="text-light mb-0">Pantau seluruh transaksi pemesanan tiket.</p></div>
<a class="btn btn-dark" href="<?= base_url('/admin/laporan') ?>">Laporan</a>
</div>
<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>Kode</th><th>Pelanggan</th><th>Film</th><th>Jadwal</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php if (empty($bookings)): ?><tr><td colspan="8" class="text-center py-4 text-muted">Belum ada booking.</td></tr>
<?php else: foreach ($bookings as $booking): ?>
<?php
$statusClass=match($booking['status']){'confirmed'=>'success','cancelled'=>'danger',default=>'warning'};
$paymentClass=match($booking['payment_status']??''){'verified'=>'success','rejected'=>'danger','pending'=>'warning',default=>'secondary'};
?>
<tr>
<td class="fw-semibold"><?= esc($booking['booking_code']) ?></td>
<td><?= esc($booking['customer_name']) ?><div class="small text-muted"><?= esc($booking['email']) ?></div></td>
<td><?= esc($booking['title']) ?><div class="small text-muted"><?= esc($booking['theater_name']) ?></div></td>
<td><?= date('d M Y',strtotime($booking['show_date'])) ?><div class="small"><?= date('H:i',strtotime($booking['show_time'])) ?> WIB</div></td>
<td>Rp <?= number_format($booking['total_amount'],0,',','.') ?></td>
<td><span class="badge text-bg-<?= $paymentClass ?>"><?= esc($booking['payment_status']?:'belum upload') ?></span></td>
<td><span class="badge text-bg-<?= $statusClass ?>"><?= esc($booking['status']) ?></span></td>
<td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('/admin/booking/'.$booking['id']) ?>">Detail</a></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
