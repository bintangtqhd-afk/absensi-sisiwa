<?php
require_once 'config/database.php';
require_once 'templates/header.php';

$siswa = $pdo->query("SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id ORDER BY s.nama_siswa ASC")->fetchAll();
$guru = $pdo->query("SELECT * FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold"><i class="bi bi-qr-code"></i> Kartu QR Siswa & Guru</h4>
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak Semua</button>
</div>

<ul class="nav nav-tabs mb-4" id="qrTab" role="tablist">
  <li class="nav-item">
    <button class="nav-link active" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#tab-siswa">QR Siswa</button>
  </li>
  <li class="nav-item">
    <button class="nav-link" id="guru-tab" data-bs-toggle="tab" data-bs-target="#tab-guru">QR Guru</button>
  </li>
</ul>

<div class="tab-content">
    <!-- QR Siswa -->
    <div class="tab-pane fade show active" id="tab-siswa">
        <div class="row g-3">
            <?php foreach ($siswa as $s): ?>
                <div class="col-md-3 col-sm-6 text-center">
                    <div class="card p-3 border">
                        <div class="qr-item d-flex justify-content-center mb-2" data-qr="SISWA:<?= htmlspecialchars($s['nis']) ?>"></div>
                        <h6 class="fw-bold mb-0"><?= htmlspecialchars($s['nama_siswa']) ?></h6>
                        <small class="text-muted">NIS: <?= htmlspecialchars($s['nis']) ?> | <?= htmlspecialchars($s['nama_kelas'] ?? '-') ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($siswa)): ?>
                <div class="col-12"><div class="alert alert-info">Belum ada data siswa. Tambahkan di menu Siswa.</div></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- QR Guru -->
    <div class="tab-pane fade" id="tab-guru">
        <div class="row g-3">
            <?php foreach ($guru as $g): ?>
                <div class="col-md-3 col-sm-6 text-center">
                    <div class="card p-3 border">
                        <div class="qr-item d-flex justify-content-center mb-2" data-qr="GURU:<?= htmlspecialchars($g['username']) ?>"></div>
                        <h6 class="fw-bold mb-0"><?= htmlspecialchars($g['nama_lengkap']) ?></h6>
                        <small class="text-muted">ID: <?= htmlspecialchars($g['username']) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Library QRCode.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.qr-item').forEach(function(elem) {
        new QRCode(elem, {
            text: elem.getAttribute('data-qr'),
            width: 120,
            height: 120
        });
    });
});
</script>

<?php require_once 'templates/footer.php'; ?>