<div class="card p-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <i class="fas fa-history fa-2x text-neon-cyan me-3"></i>
            <h2 class="d-inline fw-bold mb-0">Riwayat Laporan</h2>
        </div>
        <span class="badge bg-neon text-dark fw-semibold px-3 py-2" style="background: linear-gradient(45deg, var(--neon-cyan), var(--neon-purple));">Status Terkini</span>
    </div>
    <?php 
    while($r = mysqli_fetch_assoc($h)){ ?>
        <div class="glass-card mb-4 p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <i class="fas fa-map-marker-alt text-neon-cyan me-2"></i>
                    <h5 class="d-inline mb-0"><b><?= $r['lokasi'] ?></b></h5>
                </div>
                <span class="badge px-3 py-2 fw-semibold"><?= $r['waktu'] ?></span>
            </div>
                <span class="badge bg-secondary"><?= $r['waktu'] ?></span>
            </div>
            <p class="text-muted mt-2"><?= $r['ket'] ?></p>
            <div class="mt-2 p-2 bg-light rounded border">
                <strong>Status:</strong> 
                <span class="badge status-badge px-4 py-2 fw-semibold fs-6 <?= (isset($r['status']) && $r['status']=='Selesai' ? 'bg-success-neon' : 'bg-warning-neon') ?>">
                    <i class="fas fa-<?= (isset($r['status']) && $r['status']=='Selesai' ? 'check' : 'clock') ?> me-1"></i>
                    <?= isset($r['status']) ? $r['status'] : 'Menunggu Antrian' ?>
                </span>
                <strong>Feedback:</strong> 
                <span class="text-primary">
                    <?= !empty($r['feedback']) ? $r['feedback'] : 'Admin belum memberikan tanggapan' ?>
                </span>
            </div>
        </div>
    <?php } ?>
</div>
