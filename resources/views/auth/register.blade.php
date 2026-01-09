<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | PSB SMK ESTER</title>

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
            background: linear-gradient(135deg, #e0e7ff, #f8fafc);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .register-wrapper {
            width: 100%;
            max-width: 480px;
            padding: 20px;
        }

        .school-title {
            text-align: center;
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 8px;
            letter-spacing: 2px;
        }

        .subtitle {
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 30px;
        }

        .register-card {
            background: white;
            border-radius: 22px;
            padding: 45px 35px;
            box-shadow: 0 25px 50px rgba(37,99,235,0.15);
            border: 1px solid #e0e7ff;
        }

        .register-card h2 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .register-card p {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 12px;
            padding: 14px 16px;
            border: 1px solid #c7d2fe;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        .form-control::placeholder {
            font-size: 0.85rem;
            color: #94a3b8;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 15px 30px rgba(37,99,235,0.35);
            transition: 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.85rem;
            color: #475569;
        }

        .login-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="school-title">
        SMK ESTER
    </div>
    <div class="subtitle">
        Penerimaan Siswa Baru Tahun Ajaran 2026
    </div>

    <div class="register-card">
        <h2>Buat Akun Baru</h2>
        <p>Lengkapi data di bawah ini untuk memulai pendaftaran</p>

        <!-- FITUR TETAP SAMA, TIDAK DIUBAH -->
        <form method="POST" action="/register">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Nama sesuai ijazah"
                       required
                       value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email Aktif</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="contoh@email.com"
                       required
                       value="{{ old('email') }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Minimal 8 karakter"
                       required>
            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="/login">Login di sini</a>
        </div>
    </div>
</div>

</body>
</html>
