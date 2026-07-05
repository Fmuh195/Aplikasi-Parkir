<?php
// ============================================
// scanbarcode.php
// Halaman scan barcode - menangani masuk & keluar
// ============================================

session_start();
if (!isset($_SESSION['login']) || !isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'user') {
    header("location:../index.php");
    exit;
}

include('../config/config.php');
$user_id = $_SESSION['user_id'];

// Cek status parkir user saat ini untuk tampilan UI
$cekParkir = mysqli_query($koneksi,
    "SELECT * FROM parkir WHERE user_id = '$user_id' AND status = 'parkir' LIMIT 1"
);
$sedangParkir = mysqli_fetch_assoc($cekParkir);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/icon" href="assets/logo/favicon.png" />
    <title>Scan Barcode</title>
    <script src="assets/js/quangga.min.js"></script>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
            font-family: sans-serif;
        }
        .card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            padding: 20px;
            text-align: center;
            width: 350px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }
        .status-masuk  { background-color: #e6f4ea; color: #1a7f37; }
        .status-keluar { background-color: #fff3cd; color: #856404; }

        #interactive {
            width: 100%;
            height: 250px;
            overflow: hidden;
            border-radius: 10px;
            background: #000;
            margin-bottom: 10px;
            position: relative;
        }
        #interactive video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        canvas.drawingBuffer {
            position: absolute;
            left: 0;
            top: 0;
        }

        /* Progress bar deteksi */
        #progressWrap {
            width: 100%;
            background: #e9ecef;
            border-radius: 10px;
            height: 8px;
            margin: 8px 0;
            overflow: hidden;
            display: none;
        }
        #progressBar {
            height: 8px;
            background: #28a745;
            border-radius: 10px;
            width: 0%;
            transition: width 0.1s;
        }

        #message {
            margin: 10px 0;
            font-size: 14px;
            color: #555;
            font-weight: bold;
            min-height: 20px;
        }

        /* Loading overlay saat proses */
        #loadingOverlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            font-size: 16px;
        }
        .spinner {
            width: 48px;
            height: 48px;
            border: 5px solid #fff;
            border-top-color: #28a745;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 12px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 15px;
        }
        button {
            padding: 12px;
            cursor: pointer;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-download { background-color: #28a745; color: white; }
        .btn-download:hover { background-color: #218838; }

        .link-back {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #666;
            font-size: 13px;
        }
    </style>
</head>

<body>

<!-- Loading Overlay -->
<div id="loadingOverlay">
    <div class="spinner"></div>
    <span id="loadingText">Memproses...</span>
</div>

<div class="card">
    <h3 style="margin-top: 0;">Scan Barcode</h3>

    <!-- Badge status parkir -->
    <?php if ($sedangParkir): ?>
        <div class="status-badge status-keluar">
            🚗 Sedang Parkir — Scan untuk Keluar
        </div>
    <?php else: ?>
        <div class="status-badge status-masuk">
            ✅ Belum Parkir — Scan untuk Masuk
        </div>
    <?php endif; ?>

    <div id="interactive"></div>

    <!-- Progress bar deteksi -->
    <div id="progressWrap">
        <div id="progressBar"></div>
    </div>

    <p id="message">Arahkan kamera ke barcode</p>

    <div class="btn-group">
        <button class="btn-download" onclick="downloadFile('barcode123')">Download Barcode 123</button>
        <button class="btn-download" onclick="downloadFile('barcode321')">Download Barcode 321</button>
    </div>

    <a href="javascript:history.back()" class="link-back">← Kembali</a>
</div>

<script>
let lastResult    = null;
let detectionCount = 0;
const requiredConfidence = 5; // Barcode harus terbaca 5x berturut-turut
let isProcessing  = false;    // Mencegah double-submit

function downloadFile(namaFile) {
    var link = document.createElement('a');
    link.href = "assets/images/" + namaFile + ".jpeg";
    link.download = namaFile + ".jpeg";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function showLoading(text) {
    document.getElementById('loadingText').textContent = text;
    document.getElementById('loadingOverlay').style.display = 'flex';
}

function hideLoading() {
    document.getElementById('loadingOverlay').style.display = 'none';
}

Quagga.init({
    inputStream: {
        name: "Live",
        type: "LiveStream",
        target: document.querySelector('#interactive'),
        constraints: {
            width:  { min: 640, ideal: 1280 },
            height: { min: 480, ideal: 720 },
            facingMode: "environment",
            aspectRatio: { min: 1, max: 2 }
        },
        area: { top: "10%", right: "10%", left: "10%", bottom: "10%" }
    },
    locate: true,
    frequency: 10,
    halfSample: true,
    decoder: {
        readers: ["code_128_reader"],
        multiple: false
    },
    locator: {
        patchSize: "medium",
        halfSample: true
    }
}, function(err) {
    if (err) {
        document.getElementById('message').textContent = 'Error: Kamera tidak aktif atau tidak didukung';
        document.getElementById('message').style.color = 'red';
        console.error(err);
        return;
    }
    Quagga.start();
});

Quagga.onDetected(function(data) {
    // Jangan proses jika sedang fetch ke server
    if (isProcessing) return;

    var barcode = data.codeResult.code;

    // Verifikasi: barcode harus terbaca stabil beberapa kali
    if (barcode === lastResult) {
        detectionCount++;
    } else {
        lastResult     = barcode;
        detectionCount = 1;
    }

    // Update progress bar
    var progress = Math.min((detectionCount / requiredConfidence) * 100, 100);
    document.getElementById('progressWrap').style.display = 'block';
    document.getElementById('progressBar').style.width    = progress + '%';
    document.getElementById('message').textContent        = 'Mendeteksi barcode... (' + detectionCount + '/' + requiredConfidence + ')';
    document.getElementById('message').style.color        = '#555';

    if (detectionCount >= requiredConfidence) {
        // Validasi barcode yang diizinkan
        if (barcode === "BARCODE123" || barcode === "BARCODE321") {

            isProcessing = true;
            Quagga.stop();
            showLoading('Memproses scan...');

            document.getElementById('message').textContent = "Terdeteksi: " + barcode;
            document.getElementById('message').style.color = "green";

            fetch('datahandler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'barcode=' + encodeURIComponent(barcode)
            })
            .then(res => res.json())
            .then(response => {
                hideLoading();

                if (response.status === 'masuk') {
                    // ✅ Scan masuk berhasil → ke dashboard/halaman utama
                    alert('✅ ' + response.message + '\nNopol: ' + response.nopol);
                    window.location.href = "../index.php"; // Ganti sesuai halaman utama kamu

                } else if (response.status === 'keluar') {
                    // 🚗 Scan keluar berhasil → ke halaman detail & pembayaran
                    alert('🚗 ' + response.message);
                    window.location.href = "detailParkir.php";

                } else {
                    // ❌ Ada error dari server
                    alert('❌ ' + response.message);
                    isProcessing = false;
                    Quagga.start();
                    detectionCount = 0;
                    document.getElementById('progressWrap').style.display = 'none';
                }
            })
            .catch(err => {
                hideLoading();
                console.error(err);
                alert('Terjadi kesalahan koneksi. Silakan coba lagi.');
                isProcessing = false;
                Quagga.start();
                detectionCount = 0;
                document.getElementById('progressWrap').style.display = 'none';
            });
        }
    }
});
</script>

</body>
</html>