<div class="card p-5">
    <div class="d-flex align-items-center mb-4">
        <i class="fas fa-tags fa-2x text-neon-purple me-3"></i>
        <h2 class="fw-bold mb-0">Kategori Fasilitas</h2>
    </div>
    
    <?php if (!empty($msg)): ?>
        <div class="alert <?= (strpos($msg, 'Gagal') === false) ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <form method="post" class="input-group mb-3">
        <input name="nama" class="form-control" placeholder="Kategori Baru..." required>
        <button name="add_kat" class="btn btn-primary px-4">Tambah</button>
    </form>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr><th>Nama Kategori</th><th>Tindakan</th></tr>
        </thead>
        <tbody>
        <?php $k = q("SELECT * FROM kategori"); while($r = mysqli_fetch_assoc($k)): ?>
            <tr>
                <td><?= htmlspecialchars($r['ket_kategori']) ?></td>
                <td>
                    <a href="?page=kategori&del_kat=<?= $r['id_kategori'] ?>" 
                       class="btn btn-outline-danger btn-sm" 
                       onclick="return confirm('Yakin hapus kategori \"<?= htmlspecialchars($r['ket_kategori']) ?>\"? Data aspirasi terkait juga akan terhapus!')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
