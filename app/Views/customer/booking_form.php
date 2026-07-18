<div class="row justify-content-center">
    <div class="col-xl-10">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-8">
                        <span class="badge text-bg-danger mb-2"><?= esc($schedule['category_name']) ?></span>
                        <h1 class="h3 fw-bold"><?= esc($schedule['title']) ?></h1>
                        <p class="mb-1"><?= date('d M Y', strtotime($schedule['show_date'])) ?> pukul <?= date('H:i', strtotime($schedule['show_time'])) ?> WIB</p>
                        <p class="text-muted"><?= esc($schedule['theater_name']) ?> &middot; Rp <?= number_format($schedule['price'], 0, ',', '.') ?> / tiket</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="small text-muted">Kursi tersedia</div>
                        <div class="h4"><?= esc($schedule['total_seats'] - count($bookedSeats)) ?> dari <?= esc($schedule['total_seats']) ?></div>
                    </div>
                </div>

                <div class="screen">LAYAR BIOSKOP</div>

                <form method="post" action="<?= base_url('/pelanggan/booking/simpan') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="schedule_id" value="<?= esc($schedule['id']) ?>">

                    <div class="seat-grid mb-4">
                        <?php foreach ($seats as $seat): ?>
                            <?php $isBooked = in_array($seat, $bookedSeats, true); ?>
                            <div class="seat <?= $isBooked ? 'booked' : '' ?>">
                                <input type="checkbox"
                                       id="seat-<?= esc($seat) ?>"
                                       name="seats[]"
                                       value="<?= esc($seat) ?>"
                                       <?= $isBooked ? 'disabled' : '' ?>>
                                <label for="seat-<?= esc($seat) ?>"><?= esc($seat) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                        <span><span class="badge text-bg-light border">&nbsp;&nbsp;</span> Tersedia</span>
                        <span><span class="badge text-bg-success">&nbsp;&nbsp;</span> Dipilih</span>
                        <span><span class="badge text-bg-danger">&nbsp;&nbsp;</span> Sudah dipesan</span>
                    </div>

                    <div class="alert alert-info">
                        Pilih kursi yang diinginkan. Pembayaran akan diproses melalui <strong>Midtrans</strong> (Transfer Bank, E-Wallet, Kartu Kredit).
                    </div>

                    <div class="d-flex justify-content-between">
                        <a class="btn btn-outline-secondary" href="<?= base_url('/') ?>">Kembali</a>
                        <button class="btn btn-danger">Simpan & Lanjut Bayar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
