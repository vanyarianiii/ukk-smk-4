<div class="card p-5">
    <div class="d-flex align-items-center mb-4">
        <i class="fas fa-user-shield fa-2x text-neon-pink me-3"></i>
        <h2 class="fw-bold mb-0">Kelola Admin</h2>
    </div>
    
    <?php if (!empty($msg)): ?>
        <div class="alert <?= strpos($msg, 'sudah digunakan') !== false ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <form method="post" class="row g-2 mb-4">
        <div class="col-md-5"><input name="username" class="form-control" placeholder="Username" required></div>
        <div class="col-md-5"><input name="password" class="form-control" placeholder="Password" required></div>
        <div class="col-md-2"><button name="add_admin" class="btn btn-primary w-100">Tambah</button></div>
    </form>
    <table class="table table-striped align-middle">
        <thead class="table-light">
        <tr><th>Username</th><th>Password (Edit)</th><th class="text-center">Aksi</th></tr>
        </thead>
        <tbody>
            <?php $ad = q("SELECT * FROM admin"); while($r = mysqli_fetch_assoc($ad)): ?>
                <tr>
                    <td><?= $r['username'] ?></td>
                    <td>
                        <form method="post" class="input-group input-group-sm">
                            <input type="hidden" name="username" value="<?= $r['username'] ?>">
                            <input name="password" class="form-control" value="<?= $r['password'] ?>">
                            <button name="edit_admin" class="btn btn-warning">Simpan</button>
                        </form>
                    </td>
                    <td class="text-center">
                        <a href="?page=user_admin&del_admin=<?= $r['username'] ?>" 
                        class="btn btn-danger btn-sm" 
                        onclick="return confirm('Yakin hapus admin <?= $r['username'] ?>?')">
                        Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
