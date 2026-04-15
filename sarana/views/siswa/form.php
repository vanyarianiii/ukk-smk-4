<?php 
if(isset($_SESSION['login_success'])) {
    echo '<div class="alert alert-success glass-alert alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>' . $_SESSION['login_success'] . '
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    unset($_SESSION['login_success']);
}
if (isset($msg) && !empty(trim($msg))) {
    echo '<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            ' . htmlspecialchars($msg) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
?>
<div class="card p-5">
    <div class="text-center mb-5">
        <i class="fas fa-bullhorn fa-4x mb-4 text-neon-purple"></i>
        <h2 class="fw-bold mb-2">Kirim Aspirasi</h2>
        <p class="text-secondary">Laporkan keluhan fasilitas sekolah</p>
    </div>
    <form method="post">
        <div class="mb-3">
            <label class="form-label fw-bold text-white mb-3">Kategori Fasilitas <i class="fas fa-list ms-1"></i></label>
<div class="input-group mb-4">
                <span class="input-group-text bg-transparent border-0 text-neon-purple"><i class="fas fa-tag"></i></span>
                <select name="id_kategori" class="form-select form-select-lg category-select">
                <?php 
                $k = q("SELECT * FROM kategori"); 
                while($r = mysqli_fetch_assoc($k)) {
                    echo "<option value='$r[id_kategori]'>📍 " . htmlspecialchars($r['ket_kategori']) . "</option>"; 
                }
                ?>
            </select>
</div>
        <div class="mb-3">
                <div class="input-group mb-4">
                    <span class="input-group-text bg-transparent border-0 text-neon-cyan"><i class="fas fa-map-marker-alt"></i></span>
                    <input name="lokasi" class="form-control" placeholder="Lokasi (Contoh: Kantin, Lab Komp)" required>
                </div>
        <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-neon-pink" style="border-right: 0;"><i class="fas fa-comment-dots"></i></span>
                    <textarea name="ket" class="form-control rounded-end" placeholder="Jelaskan secara detail masalah yang terjadi..." rows="5" required style="border-left: 0;"></textarea>
                </div>
            </div>
        <div class="text-center mt-5">
            <button name="kirim" class="btn btn-success btn-lg px-5">
                <i class="fas fa-paper-plane me-2"></i>Kirim Laporan
            </button>
        </div>
    </form>
</div>
