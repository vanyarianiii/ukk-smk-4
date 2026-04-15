<div class="row justify-content-center mt-4">
    <div class="col-lg-5 col-md-6 col-sm-8">
        <div class="card p-5 text-center position-relative overflow-hidden">
            <div class="neon-glow"></div>
            <img src="images/smkn4bandung.png" alt="" height="200px" width="200px" class="d-block mx-auto mb-3">
            <h2 class="mb-4 fw-bold text-white">Daftar Siswa Baru</h2>
            <p class="text-secondary mb-4">Buat akun untuk melaporkan aspirasi</p>
            <?php if(isset($msg) && !empty(trim($msg))): ?>
            <div class="<?= strpos($msg, 'berhasil') !== false ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show mb-4 glass-alert" role="alert">
                <?= htmlspecialchars($msg) ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-transparent border-0 text-neon-cyan"><i class="fas fa-id-card"></i></span>
                        <input name="nis" class="form-control" placeholder="NIS" required>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-transparent border-0 text-neon-purple"><i class="fas fa-lock"></i></span>
                        <input name="kelas" class="form-control" placeholder="Kelas / Password" required>
                    </div>
                </div>
                <button name="register" class="btn btn-primary w-100">Daftar Sekarang</button>
            </form>
            <hr>
            <a href="?page=login" class="text-decoration-none">Sudah punya akun? Login</a>
        </div>
    </div>
</div>
