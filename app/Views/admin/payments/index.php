<div class="mb-4">
<h1 class="h3 fw-bold mb-1 text-white">Data Pembayaran</h1>
<p class="text-white mb-0">Kelola pembayaran tiket bioskop (Midtrans).</p>
</div>
<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr>
    <th>Kode</th><th>Pelanggan</th><th>Film</th><th>Total</th><th>Metode</th><th>Status Midtrans</th><th>Status</th><th width="240">Aksi</th>
</tr></thead>
<tbody>
<?php if(empty($payments)): ?><tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pembayaran.</td></tr>
<?php else: foreach($payments as $payment): ?>
<?php
$statusClass = match($payment['status']){'verified'=>'success','rejected'=>'danger','waiting'=>'info',default=>'warning'};
$midtransStatus = midtrans_status_label($payment['transaction_status']);
$method = payment_method_label($payment['method']);
?>
<tr>
<td class="fw-semibold"><?= esc($payment['booking_code']) ?></td>
<td><?= esc($payment['customer_name']) ?></td>
<td><?= esc($payment['title']) ?></td>
<td>Rp <?= number_format($payment['total_amount'],0,',','.') ?></td>
<td><?= $method ?></td>
<td><span class="badge text-bg-info"><?= esc($midtransStatus) ?></span></td>
<td><span class="badge text-bg-<?= $statusClass ?>"><?= payment_status_label($payment['status']) ?></span></td>
<td>
<form method="post" action="<?= base_url('/admin/pembayaran/status/'.$payment['id']) ?>" class="d-flex gap-2">
<?= csrf_field() ?>
<select class="form-select form-select-sm" name="status">
<option value="pending" <?= $payment['status']==='pending'?'selected':'' ?>>Pending</option>
<option value="waiting" <?= $payment['status']==='waiting'?'selected':'' ?>>Waiting</option>
<option value="verified" <?= $payment['status']==='verified'?'selected':'' ?>>Verified</option>
<option value="rejected" <?= $payment['status']==='rejected'?'selected':'' ?>>Rejected</option>
</select>
<button class="btn btn-sm btn-dark">Simpan</button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
