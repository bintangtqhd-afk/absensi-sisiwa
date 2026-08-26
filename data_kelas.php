<?php
require_once 'config/database.php';
require_once 'templates/header.php';

if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kelas'])) {
    $nama_kelas = trim($_POST['nama_kelas']);
    $jurusan    = trim($_POST['jurusan']);
    $pembimbing = $_POST['pembimbing_id'] ?: null;

    if ($nama_kelas) {
        $stmt = $pdo->prepare("INSERT INTO kelas (nama_kelas, jurusan, pembimbing_id) VALUES (?, ?, ?)");
        $stmt->execute([$nama_kelas, $jurusan, $pembimbing]);
    }
}

$gurus = $pdo->query("SELECT * FROM users WHERE role = 'guru'")->fetchAll();
$kelas = $pdo->query("SELECT k.*, u.nama_lengkap as pembimbing FROM kelas k LEFT JOIN users u ON k.pembimbing_id = u.id")->fetchAll();
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card p-3">
            <h5 class="fw-bold mb-3">Tambah Kelas</h5>
            <form method="POST">
                <input type="hidden" name="tambah_kelas" value="1">
                <div class="mb-2">
                    <label class="form-label">Nama Kelas</label>
                    <input type="text" name="nama_kelas" placeholder="Contoh: XII RPL 1" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" placeholder="Rekayasa Perangkat Lunak" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Guru Pembimbing / Wali Kelas</label>
                    <select name="pembimbing_id" class="form-select">
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach ($gurus as $g): ?>
                            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama_lengkap']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Kelas</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-3">
            <h5 class="fw-bold mb-3">Daftar Kelas</h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr><th>#</th><th>Nama Kelas</th><th>Jurusan</th><th>Pembimbing</th></tr>
                </thead>
                <tbody>
                <?php $no=1; foreach ($kelas as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($k['nama_kelas']) ?></td>
                        <td><?= htmlspecialchars($k['jurusan']) ?></td>
                        <td><?= htmlspecialchars($k['pembimbing'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>