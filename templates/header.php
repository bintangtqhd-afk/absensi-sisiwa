<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi QR Code</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f4f6f9; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .card { border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-qr-code-scan me-2"></i>AbsensiQR</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
      <span class="navbar-toggler-nav-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="scan.php"><i class="bi bi-camera"></i> Scan QR</a></li>
        <li class="nav-item"><a class="nav-link" href="generate_qr.php"><i class="bi bi-qr-code"></i> Kartu QR</a></li>
        <li class="nav-item"><a class="nav-link" href="rekap_absensi.php"><i class="bi bi-file-earmark-text"></i> Rekap Absensi</a></li>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <li class="nav-item"><a class="nav-link" href="data_siswa.php"><i class="bi bi-people"></i> Siswa</a></li>
        <li class="nav-item"><a class="nav-link" href="data_kelas.php"><i class="bi bi-building"></i> Kelas</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center text-white">
        <span class="me-3"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nama_lengkap']); ?> (<?= strtoupper($_SESSION['role']); ?>)</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </div>
</nav>
<div class="container pb-5">