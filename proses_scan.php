<?php
header('Content-Type: application/json');
require_once 'config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['qr_data'])) {
    echo json_encode(['status' => 'error', 'message' => 'Data QR tidak ditemukan.']);
    exit;
}

$qr_data = trim($input['qr_data']);
$parts = explode(':', $qr_data);

if (count($parts) < 2) {
    echo json_encode(['status' => 'error', 'message' => 'Format QR tidak valid!']);
    exit;
}

$tipe = strtoupper($parts[0]);
$kode = trim($parts[1]);
$tanggal = date('Y-m-d');
$jam = date('H:i:s');

try {
    if ($tipe === 'SISWA') {
        // Cari siswa berdasarkan NIS
        $stmt = $pdo->prepare("SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id WHERE s.nis = ?");
        $stmt->execute([$kode]);
        $siswa = $stmt->fetch();

        if (!$siswa) {
            echo json_encode(['status' => 'error', 'message' => 'Siswa dengan NIS ' . $kode . ' tidak terdaftar!']);
            exit;
        }

        // Cek apakah sudah absen hari ini
        $cek = $pdo->prepare("SELECT * FROM absensi_siswa WHERE siswa_id = ? AND tanggal = ?");
        $cek->execute([$siswa['id'], $tanggal]);

        if ($cek->rowCount() > 0) {
            echo json_encode([
                'status' => 'error', 
                'message' => "Siswa {$siswa['nama_siswa']} sudah absen hadir hari ini!"
            ]);
            exit;
        }

        // Simpan Absen Siswa
        $ins = $pdo->prepare("INSERT INTO absensi_siswa (siswa_id, tanggal, status, keterangan) VALUES (?, ?, 'Hadir', ?)");
        $ins->execute([$siswa['id'], $tanggal, "Hadir via scan QR pada $jam"]);

        echo json_encode([
            'status' => 'success',
            'message' => "Absensi Berhasil!",
            'detail' => "{$siswa['nama_siswa']} (Kelas: {$siswa['nama_kelas']}) - Hadir: {$jam}"
        ]);
        exit;

    } elseif ($tipe === 'GURU') {
        // Cari guru berdasarkan username / ID
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR id = ?");
        $stmt->execute([$kode, $kode]);
        $guru = $stmt->fetch();

        if (!$guru || $guru['role'] !== 'guru') {
            echo json_encode(['status' => 'error', 'message' => 'Data Guru tidak valid!']);
            exit;
        }

        // Cek apakah sudah absen masuk hari ini
        $cek = $pdo->prepare("SELECT * FROM absensi_guru WHERE guru_id = ? AND tanggal = ?");
        $cek->execute([$guru['id'], $tanggal]);

        if ($cek->rowCount() > 0) {
            echo json_encode([
                'status' => 'error', 
                'message' => "Guru {$guru['nama_lengkap']} sudah melakukan absensi hari ini!"
            ]);
            exit;
        }

        // Simpan Absen Guru
        $ins = $pdo->prepare("INSERT INTO absensi_guru (guru_id, tanggal, jam_masuk) VALUES (?, ?, ?)");
        $ins->execute([$guru['id'], $tanggal, $jam]);

        echo json_encode([
            'status' => 'success',
            'message' => "Absensi Guru Berhasil!",
            'detail' => "{$guru['nama_lengkap']} - Jam Masuk: {$jam}"
        ]);
        exit;

    } else {
        echo json_encode(['status' => 'error', 'message' => 'Jenis QR tidak dikenali!']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}