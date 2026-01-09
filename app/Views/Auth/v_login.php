<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login BumDes</title>
    <link rel="icon" href="<?= base_url('back-end/assets/img/logobumdes.png') ?>" type="image/x-icon">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-blue: #007bff;
            --light-blue: #e3f2fd;
            --white: #ffffff;
            --text-dark: #212529;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #a8d8ff 0%, #f0f8ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 0 15px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .login-card:hover {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
        }

        .login-header {
            text-align: center;
            padding: 30px 30px 20px 30px;
            border-bottom: 1px solid var(--border-color);
        }

        .login-header img {
            width: 70px;
            height: auto;
            margin-bottom: 15px;
        }

        .login-header h3 {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 14px;
            margin: 0;
        }

        .login-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .form-control {
            background-color: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Role Selection Styling */
        .role-selection-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .role-option {
            position: relative;
            cursor: pointer;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .role-option-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 10px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            background: var(--white);
            transition: all 0.2s ease-in-out;
            text-align: center;
        }

        .role-option input[type="radio"]:checked+.role-option-card {
            border-color: var(--primary-blue);
            background-color: var(--light-blue);
            transform: scale(1.05);
        }

        .role-option-card:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
        }

        .role-icon {
            font-size: 30px;
            color: var(--primary-blue);
            margin-bottom: 8px;
        }

        .role-option-card strong {
            font-weight: 600;
            font-size: 15px;
            color: var(--text-dark);
        }

        .role-option-card small {
            color: var(--text-muted);
            font-size: 12px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            background-color: var(--primary-blue);
            border: none;
            color: var(--white);
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-login:hover {
            background-color: #0056b3;
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .alert {
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .credentials-info {
            background-color: var(--light-blue);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 13px;
            text-align: center;
            color: var(--text-muted);
        }

        .credentials-info p {
            margin: 0;
        }

        .credentials-info code {
            background-color: var(--white);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', Courier, monospace;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-home a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-wrapper {
                padding: 0 10px;
            }

            .login-header,
            .login-body {
                padding: 25px 20px;
            }

            .role-selection-group {
                grid-template-columns: 1fr;
                /* Stack on small screens */
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= base_url() ?>back-end/assets/img/logobumdes.png" alt="Logo BumDes">
                <h3>Selamat Datang!</h3>
                <p>Silakan login untuk melanjutkan</p>
            </div>

            <div class="login-body">
                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0 ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/login') ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label">Pilih Role</label>
                        <div class="role-selection-group">
                            <label class="role-option">
                                <input type="radio" name="role" value="admin" id="role-admin" required>
                                <div class="role-option-card">
                                    <i class="bi bi-person-gear role-icon"></i>
                                    <strong>Admin</strong>
                                    <small>Pengelola Sistem</small>
                                </div>
                            </label>
                            <label class="role-option">
                                <input type="radio" name="role" value="kasir" id="role-kasir" required>
                                <div class="role-option-card">
                                    <i class="bi bi-cash-stack role-icon"></i>
                                    <strong>Kasir</strong>
                                    <small>Transaksi Penjualan</small>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Username Input -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" value="<?= old('username') ?>" required>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-login">Masuk</button>
                </form>

                <div class="credentials-info">
                    <p class="mb-2"><strong>Info Login Default:</strong></p>
                    <p class="mb-1">Admin: <code>admin</code> / <code>password</code></p>
                    <p class="mb-0">Kasir: <code>kasir</code> / <code>password</code></p>
                </div>
            </div>
        </div>

        <div class="back-home">
            <a href="<?= base_url('/') ?>">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        // No JS needed for role selection, the :checked pseudo-class handles it.
        // This simplifies the code and improves performance.
    </script>
</body>

</html>