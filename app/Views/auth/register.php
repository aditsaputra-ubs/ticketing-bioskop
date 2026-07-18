<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 fw-bold">Registrasi Pelanggan</h1>
                <p class="text-muted">Buat akun untuk melakukan booking tiket.</p>

                <form method="post" action="<?= base_url('/register') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input class="form-control" type="text" name="name"
                               value="<?= esc(old('name')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email"
                               value="<?= esc(old('email')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ulangi Password</label>
                        <input class="form-control" type="password" name="password_confirmation" minlength="6" required>
                    </div>
                    <button class="btn btn-danger w-100">Daftar</button>
                </form>

                <hr>
                <p class="mb-0 text-center">
                    Sudah mempunyai akun?
                    <a href="<?= base_url('/login') ?>">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
