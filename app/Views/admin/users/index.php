<div class="mb-4">
<h1 class="h3 fw-bold mb-1 text-white">Data User</h1>
<p class="text-white mb-0">Daftar akun admin dan pelanggan.</p>
</div>
<div class="table-card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead class="table-light"><tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th></tr></thead>
<tbody>
<?php if(empty($users)): ?><tr><td colspan="5" class="text-center py-4 text-muted">Belum ada user.</td></tr>
<?php else: foreach($users as $i=>$user): ?>
<tr>
<td><?= $i+1 ?></td>
<td class="fw-semibold"><?= esc($user['name']) ?></td>
<td><?= esc($user['email']) ?></td>
<td><span class="badge text-bg-<?= $user['role']==='admin'?'dark':'primary' ?>"><?= esc($user['role']) ?></span></td>
<td><?= date('d M Y H:i',strtotime($user['created_at'])) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div></div>
