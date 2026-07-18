<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 fw-bold mb-1 text-white">Kategori Film</h1><p class="text-white mb-0">Kelola genre atau kategori film.</p></div>
    <a class="btn btn-danger" href="<?= base_url('/admin/kategori/tambah') ?>">Tambah Kategori</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th width="180">Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada kategori.</td></tr>
            <?php else: foreach ($categories as $i => $category): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= esc($category['name']) ?></td>
                    <td><?= esc($category['description']) ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-dark" href="<?= base_url('/admin/kategori/edit/' . $category['id']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= base_url('/admin/kategori/hapus/' . $category['id']) ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Hapus kategori ini?">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
