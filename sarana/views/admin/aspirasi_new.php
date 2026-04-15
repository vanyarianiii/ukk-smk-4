<?php 
if(isset($_SESSION['login_success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            ' . $_SESSION['login_success'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    unset($_SESSION['login_success']);
}
if (isset($msg) && !empty(trim($msg))) {
    $alert_class = (strpos($msg, 'belum') !== false) ? 'alert-danger' : 'alert-success';
    $alert_title = (strpos($msg, 'belum') !== false) ? 'Belum ada perubahan' : 'Status berhasil diubah';
    echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show mb-4" role="alert">
            ' . $alert_title . ': ' . htmlspecialchars($msg) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

// Include status helper
require_once __DIR__ . '/../../includes/status_helper.php';
?>


<div class="card p-5 mb-5 glass-card">
    <div class="text-center mb-4">
        <i class="fas fa-search fa-2x text-neon-purple me-3"></i>
        <h3 class="d-inline fw-bold mb-0">Filter Laporan</h3>
    </div>
    <form method="get" class="row g-2 text-center">
        <input type="hidden" name="page" value="aspirasi">
        <div class="col-md-4">
            <input type="date" name="tgl" class="form-control" value="<?= @$_GET['tgl'] ?>">
        </div>
        <div class="col-md-4">
            <select name="kat_cari" class="form-select form-select-lg filter-select">
                <option value="" class="filter-option">📋 Semua Kategori</option>
                <?php 
                $kc = q("SELECT * FROM kategori"); 
                while($rk = mysqli_fetch_assoc($kc)) 
                    echo "<option value='$rk[id_kategori]' ".(@$_GET['kat_cari'] == $rk['id_kategori'] ? 'selected' : '').">📍 " . htmlspecialchars($rk['ket_kategori']) . "</option>"; 
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Filter Sekarang</button>
        </div>
    </form>
</div>

<div class="card p-5">
    <div class="d-flex align-items-center mb-5">
        <i class="fas fa-list fa-2x text-neon-cyan me-3"></i>
        <h2 class="fw-bold mb-0">Daftar Pengaduan Masuk</h2>
    </div>
    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
        <table class="table table-bordered table-sm table-fixed">
            <thead class="table-light sticky-top bg-white border-bottom">
                <tr>
                    <th class="text-white" style="width: 20%; min-width: 150px;"><i class="fas fa-calendar me-1"></i>Tanggal/NIS</th>
                    <th class="text-white" style="width: 30%; min-width: 250px;"><i class="fas fa-comment me-1"></i>Pengaduan</th>
                    <th class="text-white" style="width: 50%;"><i class="fas fa-tasks me-1"></i>Status & Feedback</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $where = " WHERE 1=1 ";
                if (!empty($_GET['tgl'])) $where .= " AND DATE(ia.waktu) = '" . $_GET['tgl'] . "' ";
                if (!empty($_GET['kat_cari'])) $where .= " AND ia.id_kategori = '" . $_GET['kat_cari'] . "' ";
                
                $h_admin = q("SELECT ia.*, ap.status, ap.feedback 
                              FROM input_aspirasi ia 
                              LEFT JOIN aspirasi ap ON ia.id_pelaporan=ap.id_pelaporan 
                              $where ORDER BY ia.id_pelaporan DESC");
                              
                while($rh = mysqli_fetch_assoc($h_admin)){ ?>
                    <tr>
                        <td><small class="badge bg-secondary"><?= $rh['waktu'] ?></small><br><b>NIS: <?= $rh['nis'] ?></b></td>
                        <td><span class="text-primary fs-6 fw-bold">[<?= $rh['lokasi'] ?>]</span><br><?= $rh['ket'] ?></td>
                        <td>
                            <form method="post" class="bg-glass p-3 rounded status-form">
                                <input type="hidden" name="id_pelaporan" value="<?= $rh['id_pelaporan'] ?>">
                                <div class="mb-3">
                                    <label class="form-label mb-1 fw-bold text-neon-cyan"><i class="fas fa-toggle-on me-1"></i>Status</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-0 text-neon-cyan"><i class="fas fa-circle-notch"></i></span>
                                        <?= renderStatusSelect('status', $rh['status'], 'form-select status-priority', true, true) ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label mb-1 fw-bold text-neon-purple"><i class="fas fa-comment me-1"></i>Feedback</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-0 text-neon-purple"><i class="fas fa-comment-dots"></i></span>
                                        <input name="feedback" class="form-control" value="<?= $rh['feedback'] ?>" placeholder="Tulis feedback untuk siswa...">
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <button name="proses" class="btn btn-primary btn-lg status-btn">Update Status</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
