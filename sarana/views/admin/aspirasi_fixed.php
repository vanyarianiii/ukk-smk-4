<?php 
// ALERT LOGIN
if(isset($_SESSION['login_success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            ' . $_SESSION['login_success'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['login_success']);
}

// ALERT STATUS
if (isset($msg) && !empty(trim($msg))) {
    $alert_class = (strpos($msg, 'belum') !== false) ? 'alert-danger' : 'alert-success';
    $alert_title = (strpos($msg, 'belum') !== false) ? 'Belum ada perubahan' : 'Status berhasil diubah';
    
    echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show mb-4" role="alert">
            ' . $alert_title . ': ' . htmlspecialchars($msg) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
}

// Include status helper
require_once __DIR__ . '/../../includes/status_helper.php';
?>
</xai:function_call}

<xai:function_call name="edit_file">
<parameter name="path">


<!-- FILTER -->
<div class="card p-5 mb-5 glass-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold">Filter Laporan</h3>
    </div>

    <form method="get" class="row g-2 text-center">
        <input type="hidden" name="page" value="aspirasi">

        <div class="col-md-2">
            <input type="date" name="tgl" class="form-control" value="<?= @$_GET['tgl'] ?>">
        </div>

        <div class="col-md-3">
            <select name="kat_cari" class="form-select">
                <option value="">📋 Semua Kategori</option>
                <?php 
                $kc = q("SELECT * FROM kategori"); 
                while($rk = mysqli_fetch_assoc($kc)) { ?>
                    <option value="<?= $rk['id_kategori']; ?>" 
                        <?= (@$_GET['kat_cari'] == $rk['id_kategori']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($rk['ket_kategori']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- SEARCH GABUNG -->
        <div class="col-md-3">
            <input type="text" name="cari" class="form-control" 
                   placeholder="🔍 NIS / Nama Siswa" 
                   value="<?= @$_GET['cari'] ?>">
        </div>

        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<!-- DATA -->
<div class="card p-5">
    <h2 class="fw-bold mb-4">Daftar Pengaduan Masuk</h2>

    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Tanggal / NIS</th>
                    <th>Isi Pengaduan</th>
                    <th>Status & Feedback</th>
                </tr>
            </thead>
            <tbody>

<?php
$where = " WHERE 1=1 ";

// FILTER TANGGAL
if (!empty($_GET['tgl'])) {
    $tgl = mysqli_real_escape_string($conn, $_GET['tgl']);
    $where .= " AND DATE(ia.waktu) = '$tgl' ";
}

// FILTER KATEGORI
if (!empty($_GET['kat_cari'])) {
    $kat = mysqli_real_escape_string($conn, $_GET['kat_cari']);
    $where .= " AND ia.id_kategori = '$kat' ";
}

// FILTER GABUNG NIS + NAMA
if (!empty($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $where .= " AND (ia.nis LIKE '%$cari%' OR s.nama_siswa LIKE '%$cari%') ";
}

// QUERY
$sql = "SELECT ia.*, ap.status, ap.feedback, s.nama_siswa
        FROM input_aspirasi ia 
        LEFT JOIN aspirasi ap ON ia.id_pelaporan = ap.id_pelaporan 
        LEFT JOIN siswa s ON ia.nis = s.nis
        $where 
        ORDER BY ia.id_pelaporan DESC";

$h_admin = q($sql);

// DEBUG ERROR (PENTING)
if(!$h_admin){
    die("Query Error: " . mysqli_error($conn));
}

// LOOP DATA
while($rh = mysqli_fetch_assoc($h_admin)) { 
?>

<tr>
    <td>
        <small><?= $rh['waktu'] ?></small><br>
        <b><?= $rh['nis'] ?></b><br>
        <?= $rh['nama_siswa'] ?>
    </td>

    <td>
        <b>[<?= $rh['lokasi'] ?>]</b><br>
        <?= $rh['ket'] ?>
    </td>

    <td>
        <form method="post">

            <input type="hidden" name="id_pelaporan" value="<?= $rh['id_pelaporan'] ?>">

            <?= renderStatusSelect('status', $rh['status'], 'form-control mb-2') ?>  


            <textarea name="feedback" class="form-control mb-2" rows="2"><?= $rh['feedback'] ?></textarea>

            <button name="proses" class="btn btn-primary w-100">Update</button>
        </form>
    </td>
</tr>

<?php } ?>

            </tbody>
        </table>
    </div>
</div>