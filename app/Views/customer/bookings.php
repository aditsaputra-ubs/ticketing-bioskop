<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1 text-white">Riwayat Booking</h1>
        <p class="text-white mb-0">Semua pemesanan tiket yang pernah Anda lakukan.</p>
    </div>
</div>

<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light">
<tr>
    <th>Kode</th><th>Film</th><th>Tanggal</th><th>Jam</th><th>Theater</th><th>Tiket</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th>
</tr>
</thead>
<tbody>
<?php if (empty($bookings)): ?>
<tr><td colspan="10" class="text-center py-4 text-muted">Belum ada booking.</td></tr>
<?php else: foreach ($bookings as $b): ?>
<?php
$sClass = match($b['status']) { 'confirmed'=>'success', 'cancelled'=>'danger', default=>'warning' };
$pClass = match($b['payment_status'] ?? '') { 'verified'=>'success', 'rejected'=>'danger', 'pending'=>'warning', default=>'secondary' };
?>
<tr>
    <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
    <td><?= esc($b['title']) ?></td>
    <td><?= date('d M Y', strtotime($b['show_date'])) ?></td>
    <td><?= date('H:i', strtotime($b['show_time'])) ?></td>
    <td><?= esc($b['theater_name']) ?></td>
    <td><?= esc($b['total_tickets']) ?></td>
    <td>Rp <?= number_format($b['total_amount'], 0, ',', '.') ?></td>
    <td><span class="badge text-bg-<?= $sClass ?>"><?= esc($b['status']) ?></span></td>
    <td><span class="badge text-bg-<?= $pClass ?>"><?= esc($b['payment_status'] ?: '-') ?></span></td>
    <td><a class="btn btn-sm btn-outline-dark" href="<?= base_url('/pelanggan/booking/' . $b['id']) ?>">Detail</a></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
