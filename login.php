<?php
session_start();  // Mulai session untuk menyimpan data login

// Cek apakah pengguna sudah login
if (isset($_SESSION['email'])) {
    // Jika sudah login, langsung ke dashboard sesuai role pengguna
    switch ($_SESSION['role']) {
        case 'admin':
            header("Location: admin-dashboard.php");  // Arahkan ke dashboard admin
            exit();
        case 'warga':
            header("Location: dashboard_warga.php");  // Arahkan ke dashboard warga
            exit();
        case 'petugas':
            header("Location: petugas-dashboard.php");  // Arahkan ke dashboard petugas
            exit();
        case 'kepala_desa':
            header("Location: kepala-dashboard.php");  // Arahkan ke dashboard kepala desa
            exit();
    }
}

// Proses login ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);

    // Daftar pengguna default (simulasi dari data yang sudah ada di login.js)
    $users = [
        ['email' => 'admin@smartresident.com', 'password' => 'admin123', 'role' => 'admin'],
        ['email' => 'warga@smartresident.com', 'password' => 'warga123', 'role' => 'warga'],
        ['email' => 'petugas1@smartresident.com', 'password' => 'petugas123', 'role' => 'petugas'],
        ['email' => 'kepaladesa@smartresident.com', 'password' => 'kepala123', 'role' => 'kepala_desa']
    ];

    $userFound = false;
    foreach ($users as $user) {
        if ($user['email'] == $email && $user['password'] == $password) {
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['role'];  // Bisa disesuaikan dengan nama lengkap pengguna
            $userFound = true;
            break;
        }
    }

    if (!$userFound) {
        $error_message = "Email atau password salah!";
    } else {
        // Redirect sesuai role pengguna
        switch ($_SESSION['role']) {
            case 'admin':
                header("Location: admin-dashboard.php");
                break;
            case 'warga':
                header("Location: dashboard_warga.php");  // Halaman dashboard warga setelah login
                break;
            case 'petugas':
                header("Location: petugas-dashboard.php");
                break;
            case 'kepala_desa':
                header("Location: kepala-dashboard.php");
                break;
        }
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SmartResident</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom Style -->
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #2B8A3E, #1E612B);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            animation: fadeIn .6s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .btn-green {
            background: #2B8A3E;
            color: #fff;
            font-weight: 600;
        }
        .btn-green:hover { background: #226f34; }

        .text-green { color: #2B8A3E; }
    </style>
</head>
<body>

<div class="login-box text-center">
    <div class="mb-3">
        <i class="fa-solid fa-tree-city fa-3x text-green"></i>
        <h3 class="fw-bold text-green mt-2">SmartResident</h3>
        <p class="text-secondary">Masuk untuk melanjutkan layanan</p>
    </div>

    <?php if (isset($error_message)) { echo "<p style='color:red;'>$error_message</p>"; } ?>

    <form method="POST" action="login.php">
        <div class="text-start mb-3">
            <label class="fw-semibold">Email</label>
            <input type="email" class="form-control" id="email" name="email" required placeholder="contoh@warga.com">
        </div>

        <div class="text-start mb-3">
            <label class="fw-semibold">Password</label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••">
        </div>

        <button class="btn btn-green w-100 mt-2" type="submit">
            <i class="fa-solid fa-sign-in-alt"></i> Masuk
        </button>

        <div class="alert alert-light border small text-start mt-3">
            <div class="fw-semibold mb-1">Akun demo</div>
            <div>Admin: admin@smartresident.com / admin123</div>
            <div>Warga: warga@smartresident.com / warga123</div>
            <div>Petugas: petugas1@smartresident.com / petugas123</div>
            <div>Kepala Desa: kepaladesa@smartresident.com / kepala123</div>
            <button class="btn btn-outline-secondary btn-sm mt-2" onclick="resetDemoUsers()">Reset akun demo</button>
        </div>

        <p class="mt-3 small">
            Belum punya akun?
            <a href="register.php" class="fw-bold text-green">Daftar disini</a>
        </p>
    </form>
</div>

<script src="login.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>