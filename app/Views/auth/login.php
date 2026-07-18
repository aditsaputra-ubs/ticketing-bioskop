<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 fw-bold">Login</h1>
                <p class="text-muted">Masuk sebagai pelanggan atau admin.</p>

                <form method="post" action="<?= base_url('/login') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email"
                               value="<?= esc(old('email')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>
                    <button class="btn btn-danger w-100">Login</button>
                </form>

                <hr>
                <p class="mb-0 text-center">
                    Belum mempunyai akun?
                    <a href="<?= base_url('/register') ?>">Registrasi di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
