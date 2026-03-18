<?php
session_start();  // Mulai session untuk menyimpan data login

// Cek apakah pengguna sudah login
if (!isset($_SESSION['email'])) {
    header("Location: login.php");  // Redirect ke halaman login jika tidak login
    exit();
}

// Menyimpan laporan baru jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $laporan = trim($_POST['laporan']);
    if (!empty($laporan)) {
        $laporanData = json_decode(localStorage_get('laporan'), true) ?? [];
        $laporanData[] = ['laporan' => $laporan, 'status' => 'Menunggu Verifikasi'];
        localStorage_set('laporan', json_encode($laporanData));
        $success_message = "Laporan berhasil diajukan!";
    }
}

// Ambil daftar laporan yang sudah ada
$laporanList = json_decode(localStorage_get('laporan'), true) ?? [];

function localStorage_get($key) {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : '';
}

function localStorage_set($key, $value) {
    $_SESSION[$key] = $value;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga — SmartResident</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container mt-5">
        <h2>Dashboard Warga</h2>
        <p>Selamat datang, <strong id="user-name"></strong></p>

        <!-- Form untuk melaporkan kerusakan -->
        <h4>Laporkan Kerusakan Fasilitas</h4>
        <form method="POST" action="dashboard.php">
            <div class="mb-3">
                <label for="laporan" class="form-label">Deskripsi Kerusakan</label>
                <textarea class="form-control" id="laporan" name="laporan" required placeholder="Deskripsikan kerusakan fasilitas di sini..."></textarea>
            </div>
            <button type="submit" class="btn btn-success">Ajukan Laporan</button>
        </form>

        <!-- Menampilkan pesan sukses -->
        <div id="success-message" class="alert alert-success mt-3" style="display:none;">
            Laporan berhasil diajukan!
        </div>

        <!-- Daftar laporan yang telah diajukan -->
        <h4 class="mt-4">Laporan yang Telah Diajukan</h4>
        <ul id="laporanList" class="list-group">
            <!-- Daftar laporan akan ditampilkan di sini -->
        </ul>

        <!-- Logout -->
        <a href="logout.php" class="btn btn-outline-secondary mt-3">Logout</a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Menyimpan dan mengambil data dari localStorage
        function getLaporan() {
            return JSON.parse(localStorage.getItem('laporan')) || [];
        }

        function saveLaporan(laporan) {
            const laporanData = getLaporan();
            laporanData.push(laporan);
            localStorage.setItem('laporan', JSON.stringify(laporanData));
        }

        // Menampilkan daftar laporan
        function displayLaporan() {
            const laporanList = getLaporan();
            const laporanListElement = document.getElementById('laporanList');
            laporanListElement.innerHTML = ''; // Clear the list first
            laporanList.forEach(laporan => {
                const li = document.createElement('li');
                li.classList.add('list-group-item');
                li.innerHTML = `<strong>Status:</strong> ${laporan.status} <br><strong>Deskripsi:</strong> ${laporan.laporan}`;
                laporanListElement.appendChild(li);
            });
        }

        // Ketika form laporan disubmit
        document.querySelector('form').addEventListener('submit', function(event) {
            event.preventDefault(); // Mencegah reload halaman
            const laporanText = document.getElementById('laporan').value.trim();
            
            if (laporanText) {
                const laporan = {
                    laporan: laporanText,
                    status: 'Menunggu Verifikasi'
                };

                // Simpan laporan ke localStorage
                saveLaporan(laporan);

                // Tampilkan pesan sukses
                document.getElementById('success-message').style.display = 'block';

                // Reset form
                document.querySelector('form').reset();

                // Refresh daftar laporan
                displayLaporan();
            }
        });

        // Menampilkan nama pengguna dari session atau localStorage
        document.getElementById('user-name').innerText = localStorage.getItem('currentUserName');

        // Menampilkan daftar laporan saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', displayLaporan);
    </script>

</body>
</html>