<?php
require_once 'config/database.php';
require_once 'templates/header.php';

$filter_tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$filter_tipe    = $_GET['tipe'] ?? 'siswa';

if ($filter_tipe === 'siswa') {
    $stmt = $pdo->prepare("SELECT a.*, s.nama_siswa, s.nis, k.nama_kelas 
                           FROM absensi_siswa a 
                           JOIN siswa s ON a.siswa_id = s.id 
                           LEFT JOIN kelas k ON s.kelas_id = k.id 
                           WHERE a.tanggal = ? ORDER BY a.id DESC");
    $stmt->execute([$filter_tanggal]);
    $data_rekap = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT a.*, u.nama_lengkap, u.username 
                           FROM absensi_guru a 
                           JOIN users u ON a.guru_id = u.id 
                           WHERE a.tanggal = ? ORDER BY a.id DESC");
    $stmt->execute([$filter_tanggal]);
    $data_rekap = $stmt->fetchAll();
}
?>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-bold">Tanggal</label>
            <input type="date" name="tanggal" value="<?= htmlspecialchars($filter_tanggal) ?>" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold">Kategori Absensi</label>
            <select name="tipe" class="form-select">
                <option value="siswa" <?= $filter_tipe === 'siswa' ? 'selected' : '' ?>>Siswa</option>
                <option value="guru" <?= $filter_tipe === 'guru' ? 'selected' : '' ?>>Guru</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-filter"></i> Filter</button>
            <button type="button" onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </form>
</div>

<div class="card p-3">
    <h5 class="fw-bold mb-3">Hasil Rekap Absensi: <?= strtoupper($filter_tipe) ?> (<?= date('d-m-Y', strtotime($filter_tanggal)) ?>)</h5>
    <div class="table-responsive">
        <?php if ($filter_tipe === 'siswa'): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                <?php $no=1; foreach ($data_rekap as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kelas'] ?? '-') ?></td>
                        <td><span class="badge bg-success"><?= $row['status'] ?></span></td>
                        <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($data_rekap)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada data absensi pada tanggal ini.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        <?php else: ?>
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr><th>No</th><th>Username</th><th>Nama Guru</th><th>Jam Masuk</th></tr>
                </thead>
                <tbody>
                <?php $no=1; foreach ($data_rekap as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><span class="badge bg-primary"><?= $row['jam_masuk'] ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($data_rekap)): ?>
                    <tr><td colspan="4" class="text-center text-muted">Tidak ada data absensi guru pada tanggal ini.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>