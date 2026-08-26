<?php
require_once 'config/database.php';
require_once 'templates/header.php';

if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_siswa'])) {
    $nama = trim($_POST['nama_siswa']);
    $nis  = trim($_POST['nis']);
    $kelas_id = $_POST['kelas_id'];

    if ($nama && $nis) {
        $stmt = $pdo->prepare("INSERT INTO siswa (kelas_id, nama_siswa, nis) VALUES (?, ?, ?)");
        $stmt->execute([$kelas_id, $nama, $nis]);
        $msg = "Siswa berhasil ditambahkan!";
    }
}

$kelasList = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas ASC")->fetchAll();
$siswaList = $pdo->query("SELECT s.*, k.nama_kelas, k.jurusan FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id ORDER BY s.id DESC")->fetchAll();
?>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card p-3">
            <h5 class="fw-bold mb-3">Tambah Siswa</h5>
            <form method="POST">
                <input type="hidden" name="tambah_siswa" value="1">
                <div class="mb-2">
                    <label class="form-label">Nama Siswa</label>
                    <input type="text" name="nama_siswa" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <select name="kelas_id" class="form-select">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?> (<?= htmlspecialchars($k['jurusan']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Siswa</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-3">
            <h5 class="fw-bold mb-3">Daftar Siswa</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr><th>#</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th></tr>
                    </thead>
                    <tbody>
                    <?php $no=1; foreach ($siswaList as $s): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($s['nis']) ?></td>
                            <td><?= htmlspecialchars($s['nama_siswa']) ?></td>
                            <td><?= htmlspecialchars($s['nama_kelas'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>