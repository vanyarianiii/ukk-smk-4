<div class="card p-5">
    <div class="d-flex align-items-center mb-4">
        <i class="fas fa-users fa-2x text-neon-cyan me-3"></i>
        <h2 class="fw-bold mb-0">Data Siswa Terdaftar</h2>
    </div>
    
    <?php if (isset($_SESSION['msg']) && !empty(trim($_SESSION['msg']))): 
        $is_success = strpos($_SESSION['msg'], 'ditambahkan') !== false || strpos($_SESSION['msg'], 'updated') !== false;
        $class = $is_success ? 'alert-success' : 'alert-danger';
    ?>
    <div class="alert <?= $class ?> alert-dismissible fade show mb-3" role="alert">
        <?= htmlspecialchars($_SESSION['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg']); endif; ?>
    
    <!-- FORM TAMBAH -->
    <form method="post" class="row g-2 mb-4">
        <div class="col-md-3">
            <input name="nis" class="form-control" placeholder="NIS" required>
        </div>
        <div class="col-md-4">
            <input name="nama" class="form-control" placeholder="Nama Siswa" required>
        </div>
        <div class="col-md-3">
            <input name="kelas" class="form-control" placeholder="Kelas" required>
        </div>
        <div class="col-md-2">
            <button name="register" class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>

    <!-- TABLE -->
    <div class="table-responsive">
    <table class="table table-hover glass-table align-middle">
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $s = q("SELECT * FROM siswa ORDER BY nis ASC"); while($r = mysqli_fetch_assoc($s)): ?>
                <tr>
                    <!-- FORM EDIT (dibungkus per baris biar aman) -->
                    <form method="post">
                        <td>
                            <input type="hidden" name="nis" value="<?= $r['nis'] ?>">
                            <input type="text" name="nis_edit" 
                                   class="form-control form-control-sm fw-bold" 
                                   value="<?= $r['nis'] ?>">
                        </td>

                        <td>
                            <input type="text" name="nama" 
                                   class="form-control form-control-sm" 
                                   value="<?= $r['nama_siswa'] ?>">
                        </td>

                        <td>
                            <input type="text" name="kelas" 
                                   class="form-control form-control-sm" 
                                   value="<?= $r['kelas'] ?>">
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="submit" name="edit_siswa" 
                                        class="btn btn-warning btn-sm">
                                    <i class="fas fa-save me-1"></i>Update
                                </button>

                                <a href="?page=siswa&del_siswa=<?= $r['nis'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Hapus siswa <?= htmlspecialchars($r['nis']) ?>?')">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </a>
                            </div>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>