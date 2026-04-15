<div class="row justify-content-center mt-4">
    <div class="col-lg-5 col-md-6 col-sm-8">
        <div class="card p-5 text-center position-relative overflow-hidden">
            <div class="neon-glow"></div>
            <img src="images/smkn4bandung.png" alt="" height="200px" width="200px" class="d-block mx-auto mb-3">
            <h2 class="mb-4 fw-bold text-white">Login Sistem</h2>
            <p class="text-secondary mb-4">Masuk ke panel aspirasi sarana sekolah</p>
            <?php if(isset($msg) && !empty(trim($msg))): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <?= htmlspecialchars($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-transparent border-0 text-neon-cyan"><i class="fas fa-user"></i></span>
                        <input name="username" class="form-control" placeholder="Username / NIS" required>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-transparent border-0 text-neon-cyan"><i class="fas fa-lock"></i></span>
                        <input name="password" type="password" class="form-control" placeholder="Kelas/Password" required>
                    </div>
                </div>
                <button name="login" class="btn btn-primary w-100">Masuk</button>
            </form>
            <hr>
            <a href="?page=register" class="text-decoration-none">Belum daftar? Daftar Siswa</a>
        </div>
    </div>
</div>
