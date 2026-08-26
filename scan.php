<?php
require_once 'config/database.php';
require_once 'templates/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h4 class="fw-bold text-center mb-3"><i class="bi bi-qr-code-scan"></i> Pemindai QR Absensi</h4>
            <p class="text-center text-muted">Arahkan kamera ke QR Code Siswa atau Guru</p>

            <!-- Container Kamera Scanner -->
            <div id="reader" style="width: 100%; border-radius: 8px; overflow: hidden;"></div>

            <div id="scan-result" class="mt-3"></div>
        </div>
    </div>
</div>

<!-- Library html5-qrcode CDN -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let lastScannedCode = null;
let isProcessing = false;

function onScanSuccess(decodedText, decodedResult) {
    if (isProcessing || decodedText === lastScannedCode) {
        return;
    }

    isProcessing = true;
    lastScannedCode = decodedText;

    // Kirim AJAX ke proses_scan.php
    fetch('proses_scan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ qr_data: decodedText })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `<strong>${data.message}</strong><br>${data.detail || ''}`,
                timer: 2500,
                showConfirmButton: false
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal / Info',
                text: data.message,
                timer: 3000,
                showConfirmButton: false
            });
        }
        // Jeda 3 detik sebelum memperbolehkan scan ulang QR yang sama
        setTimeout(() => {
            isProcessing = false;
            lastScannedCode = null;
        }, 3000);
    })
    .catch(err => {
        console.error(err);
        isProcessing = false;
    });
}

const html5QrcodeScanner = new Html5QrcodeScanner("reader", { 
    fps: 10, 
    qrbox: { width: 250, height: 250 } 
});
html5QrcodeScanner.render(onScanSuccess);
</script>

<?php require_once 'templates/footer.php'; ?>