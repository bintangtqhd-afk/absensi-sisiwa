<?php
require_once 'config/database.php';
require_once 'templates/header.php';

$today = date('Y-m-d');

// Hitung total data
$total_siswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$total_guru = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'guru'")->fetchColumn();
$siswa_hadir = $pdo->query("SELECT COUNT(*) FROM absensi_siswa WHERE tanggal = '$today' AND status = 'Hadir'")->fetchColumn();
$guru_hadir = $pdo->query("SELECT COUNT(*) FROM absensi_guru WHERE tanggal = '$today'")->fetchColumn();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-light bg-white border-0 shadow-sm p-4">
            <h4 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h4>
            <p class="text-muted mb-0">Hari ini: <strong><?= date('d F Y'); ?></strong></p>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <h5>Total Siswa</h5>
            <h2 class="fw-bold"><?= $total_siswa ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <h5>Siswa Hadir Hari Ini</h5>
            <h2 class="fw-bold"><?= $siswa_hadir ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
            <h5>Total Guru</h5>
            <h2 class="fw-bold"><?= $total_guru ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-warning text-dark">
            <h5>Guru Hadir Hari Ini</h5>
            <h2 class="fw-bold"><?= $guru_hadir ?></h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history"></i> Absensi Siswa Terakhir Hari Ini</h5>
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead><tr><th>Nama</th><th>NIS</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php
                    $q = $pdo->query("SELECT a.*, s.nama_siswa, s.nis FROM absensi_siswa a JOIN siswa s ON a.siswa_id = s.id WHERE a.tanggal = '$today' ORDER BY a.id DESC LIMIT 5");
                    while ($r = $q->fetch()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['nama_siswa']) ?></td>
                            <td><?= htmlspecialchars($r['nis']) ?></td>
                            <td><span class="badge bg-success"><?= $r['status'] ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history"></i> Absensi Guru Terakhir Hari Ini</h5>
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead><tr><th>Nama Guru</th><th>Jam Masuk</th></tr></thead>
                    <tbody>
                    <?php
                    $qg = $pdo->query("SELECT a.*, u.nama_lengkap FROM absensi_guru a JOIN users u ON a.guru_id = u.id WHERE a.tanggal = '$today' ORDER BY a.id DESC LIMIT 5");
                    while ($rg = $qg->fetch()): ?>
                        <tr>
                            <td><?= htmlspecialchars($rg['nama_lengkap']) ?></td>
                            <td><span class="badge bg-primary"><?= $rg['jam_masuk'] ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>