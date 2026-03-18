<?php
session_start();  // Mulai session untuk menyimpan data registrasi

// Proses registrasi ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validasi email dan password
    if (empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "Semua kolom wajib diisi!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Password dan Konfirmasi Password tidak cocok!";
    } else {
        // Simpan data pengguna baru (untuk sementara di session atau file lain)
        $user = [
            'email' => $email,
            'password' => $password,
            'role' => 'warga', // Default role warga, bisa disesuaikan
        ];

        // Bisa simpan user ke session atau file sementara, di sini hanya contoh
        $_SESSION['new_user'] = $user;

        // Redirect ke halaman login setelah registrasi sukses
        $success_message = "Registrasi berhasil! Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi — SmartResident</title>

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
        <p class="text-secondary">Daftar untuk mengakses layanan</p>
    </div>

    <?php if (isset($error_message)) { echo "<p style='color:red;'>$error_message</p>"; } ?>
    <?php if (isset($success_message)) { echo "<p style='color:green;'>$success_message</p>"; } ?>

    <form method="POST" action="register.php">
        <div class="text-start mb-3">
            <label class="fw-semibold">Email</label>
            <input type="email" class="form-control" id="email" name="email" required placeholder="contoh@warga.com">
        </div>

        <div class="text-start mb-3">
            <label class="fw-semibold">Password</label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••">
        </div>

        <div class="text-start mb-3">
            <label class="fw-semibold">Konfirmasi Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="••••••">
        </div>

        <button class="btn btn-green w-100 mt-2" type="submit">
            <i class="fa-solid fa-user-plus"></i> Daftar
        </button>

        <p class="mt-3 small">
            Sudah punya akun?
            <a href="login.php" class="fw-bold text-green">Login di sini</a>
        </p>
    </form>
</div>

<script src="login.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>