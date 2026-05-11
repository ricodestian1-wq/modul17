<?php
session_start();

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include "koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['level']    = $user['level'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --ink: #1a1a2e;
            --accent: #e63946;
            --gold: #f4a261;
            --cream: #fef9ef;
            --muted: #6c757d;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Background decorative elements */
        body::before {
            content: '';
            position: fixed;
            top: -200px; right: -200px;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(230,57,70,0.15) 0%, transparent 70%);
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -150px; left: -150px;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244,162,97,0.1) 0%, transparent 70%);
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            position: relative;
            z-index: 10;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px; height: 64px;
            background: var(--accent);
            border-radius: 16px;
            margin-bottom: 1rem;
            box-shadow: 0 8px 32px rgba(230,57,70,0.4);
        }

        .brand-logo i { font-size: 1.8rem; color: #fff; }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--cream);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .brand-tagline {
            color: var(--muted);
            font-size: 0.85rem;
            margin-top: 4px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .login-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .login-card h2 {
            font-family: 'Playfair Display', serif;
            color: var(--cream);
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        .login-card p.subtitle {
            color: var(--muted);
            font-size: 0.875rem;
            margin-bottom: 1.75rem;
        }

        .form-label {
            color: rgba(254,249,239,0.7);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .form-control {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            color: var(--cream);
            padding: 12px 16px;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.1);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(230,57,70,0.2);
            color: var(--cream);
        }

        .form-control::placeholder { color: rgba(255,255,255,0.3); }

        .input-group .input-group-text {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.15);
            border-right: none;
            color: var(--muted);
            border-radius: 12px 0 0 12px;
        }

        .input-group .form-control { border-left: none; border-radius: 0 12px 12px 0; }
        .input-group .form-control:focus { border-left: none; }

        .btn-login {
            background: var(--accent);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 13px;
            width: 100%;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(230,57,70,0.4);
        }

        .btn-login:hover {
            background: #c1121f;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(230,57,70,0.5);
            color: #fff;
        }

        .alert-danger {
            background: rgba(230,57,70,0.15);
            border: 1px solid rgba(230,57,70,0.3);
            border-radius: 12px;
            color: #ff8080;
            font-size: 0.875rem;
        }

        .demo-accounts {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            border: 1px dashed rgba(255,255,255,0.1);
        }

        .demo-accounts p {
            color: var(--muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .demo-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin: 2px;
        }

        .badge-admin { background: rgba(230,57,70,0.2); color: #ff8080; border: 1px solid rgba(230,57,70,0.3); }
        .badge-user  { background: rgba(244,162,97,0.2); color: #f4a261; border: 1px solid rgba(244,162,97,0.3); }

        .divider {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="brand-header">
        <div class="brand-logo">
            <i class="bi bi-newspaper"></i>
        </div>
        <div class="brand-name">Portal Berita</div>
        <div class="brand-tagline">Sistem Manajemen Berita</div>
    </div>

    <div class="login-card">
        <h2>Selamat Datang</h2>
        <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

        <?php if ($error): ?>
            <div class="alert alert-danger mb-3">
                <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="username"
                           placeholder="Masukkan username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password"
                           placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="divider"></div>

        <div class="demo-accounts">
            <p>Akun Demo</p>
            <span class="demo-badge badge-admin"><i class="bi bi-shield-check me-1"></i>admin / password</span>
            <span class="demo-badge badge-user"><i class="bi bi-person me-1"></i>user1 / password</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
