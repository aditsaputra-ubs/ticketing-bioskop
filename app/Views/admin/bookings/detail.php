<?php
$statusClass=match($booking['status']){'confirmed'=>'success','cancelled'=>'danger',default=>'warning'};
$paymentClass=match($booking['payment_status']??''){'verified'=>'success','rejected'=>'danger','pending'=>'warning',default=>'secondary'};
?>
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h1 class="h3 fw-bold mb-1 text-white">Detail Booking</h1><p class="text-white mb-0"><?= esc($booking['booking_code']) ?></p></div>
<a class="btn btn-outline-secondary" href="<?= base_url('/admin/booking') ?>">Kembali</a>
</div>
<div class="row g-4">
<div class="col-lg-8">
<div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
<h2 class="h4 fw-bold"><?= esc($booking['title']) ?></h2>
<div class="row g-3 mt-1">
<div class="col-md-6"><div class="small text-muted">Pelanggan</div><div class="fw-semibold"><?= esc($booking['customer_name']) ?></div><div><?= esc($booking['email']) ?></div></div>
<div class="col-md-6"><div class="small text-muted">Jadwal</div><div class="fw-semibold"><?= date('d M Y',strtotime($booking['show_date'])) ?>, <?= date('H:i',strtotime($booking['show_time'])) ?> WIB</div></div>
<div class="col-md-6"><div class="small text-muted">Theater</div><div class="fw-semibold"><?= esc($booking['theater_name']) ?></div></div>
<div class="col-md-6"><div class="small text-muted">Kursi</div><div class="fw-semibold"><?= esc(implode(', ',$booking['seats'])) ?></div></div>
<div class="col-md-6"><div class="small text-muted">Jumlah Tiket</div><div class="fw-semibold"><?= esc($booking['total_tickets']) ?></div></div>
<div class="col-md-6"><div class="small text-muted">Total</div><div class="h5 text-danger">Rp <?= number_format($booking['total_amount'],0,',','.') ?></div></div>
</div>
<hr>
<form method="post" action="<?= base_url('/admin/booking/status/'.$booking['id']) ?>" class="row g-2 align-items-end">
<?= csrf_field() ?>
<div class="col-md-8"><label class="form-label">Status Booking</label><select class="form-select" name="status">
<?php foreach(['pending'=>'Pending','confirmed'=>'Confirmed','cancelled'=>'Cancelled'] as $value=>$label): ?>
<option value="<?= $value ?>" <?= $booking['status']===$value?'selected':'' ?>><?= $label ?></option>
<?php endforeach; ?></select></div>
<div class="col-md-4"><button class="btn btn-dark w-100">Update Status</button></div>
</form>
</div></div>
</div>
<div class="col-lg-4">
<div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
<h2 class="h5">Pembayaran</h2>
<div class="mb-3"><span class="badge text-bg-<?= $paymentClass ?> fs-6"><?= esc($booking['payment_status']?:'belum upload') ?></span></div>
<?php if(!empty($booking['payment_method'])): ?><div class="small text-muted">Metode</div><div class="fw-semibold mb-3"><?= esc($booking['payment_method']) ?></div><?php endif; ?>
<?php if(!empty($booking['paid_at'])): ?><div class="small text-muted">Waktu Upload</div><div class="fw-semibold mb-3"><?= date('d M Y H:i',strtotime($booking['paid_at'])) ?></div><?php endif; ?>
<?php if(!empty($booking['proof_file'])): ?>
<a class="btn btn-outline-danger w-100" target="_blank" href="<?= base_url('/uploads/payments/'.$booking['proof_file']) ?>">Lihat Bukti Pembayaran</a>
<?php else: ?><div class="alert alert-secondary mb-0">Pelanggan belum upload bukti.</div><?php endif; ?>
</div></div>
</div>
</div>
