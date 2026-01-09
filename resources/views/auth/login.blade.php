<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PSB SMK ESTER</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --secondary: #6366f1;
            --dark: #0f172a;
            --soft: #f8fafc;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--soft);
            min-height: 100vh;
            margin: 0;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
        }

        /* LEFT SIDE */
        .login-info {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 80px 70px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-info::after {
            content: "";
            position: absolute;
            top: -120px;
            right: -120px;
            width: 350px;
            height: 350px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
        }

        .login-info h1 {
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .login-info h4 {
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 25px;
        }

        .login-info p {
            max-width: 420px;
            opacity: 0.95;
            line-height: 1.7;
        }

        /* RIGHT SIDE */
        .login-form {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: white;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
        }

        .school-name {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .form-box h3 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .form-box p {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 14px 16px;
            border: 1px solid #cbd5f5;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 12px 25px rgba(37,99,235,0.35);
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.85rem;
            color: #475569;
        }

        .register-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .login-info {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="login-page">
    <!-- LEFT -->
    <div class="login-info">
        <h1>PSB SMK ESTER</h1>
        <h4>Tahun Ajaran 2026</h4>
        <p>
            Sistem Penerimaan Siswa Baru SMK Ester dirancang untuk memudahkan
            calon siswa dalam proses pendaftaran, verifikasi, hingga pengumuman
            hasil seleksi secara online dan transparan.
        </p>
    </div>

    <!-- RIGHT -->
    <div class="login-form">
        <div class="form-box">
            <div class="school-name">SMK ESTER</div>
            <h3>Portal Login</h3>
            <p>Silakan masuk menggunakan akun yang telah terdaftar</p>

            <!-- FITUR TETAP, TIDAK DIUBAH -->
            <form action="/login" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="masukkan email anda"
                           required
                           value="{{ old('email') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Secure Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>

                <button type="submit" class="btn-login">
                    Masuk Sekarang
                </button>
            </form>

            <div class="register-link">
                Belum punya akun?
                <a href="/register">Daftar Sekarang</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
