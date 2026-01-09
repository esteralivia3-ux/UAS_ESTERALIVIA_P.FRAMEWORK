<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB SMK Ester</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --secondary: #6366f1;
            --dark: #0f172a;
            --light-bg: #f8fafc;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: #334155;
        }

        .navbar {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary);
        }

        .navbar-brand span {
            color: var(--secondary);
        }

        .hero {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: white;
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 3.2rem;
            font-weight: 800;
        }

        .btn-main {
            background: white;
            color: var(--primary);
            font-weight: 600;
            padding: 12px 32px;
            border-radius: 50px;
        }

        .btn-alt {
            border: 2px solid white;
            color: white;
            padding: 12px 32px;
            border-radius: 50px;
        }

        .features {
            padding: 90px 0;
        }

        .feature-card {
            background: white;
            border-radius: 18px;
            padding: 35px 30px;
            height: 100%;
            border: 1px solid #e5e7eb;
            transition: 0.4s;
        }

        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        footer {
            background: var(--dark);
            color: #cbd5f5;
            padding: 35px 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/">PSB <span>SMK</span> Ester</a>
        <div class="ms-auto">
            <a href="/login" class="btn btn-link text-dark fw-semibold me-3 text-decoration-none">Login</a>
            <a href="/register" class="btn btn-primary px-4 rounded-pill">Daftar</a>
        </div>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <h5>SMK Ester Tahun Ajaran 2026</h5>
        <h1>Penerimaan Siswa Baru</h1>
        <p>
            Sistem pendaftaran online SMK Ester yang memudahkan calon siswa
            dalam proses pendaftaran, verifikasi, dan pengumuman hasil seleksi.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/register" class="btn btn-main btn-lg">Daftar Sekarang</a>
            <a href="/login" class="btn btn-alt btn-lg">Login Akun</a>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="text-center mb-5">
            <h3>Fitur Sistem PSB</h3>
            <p class="text-muted fs-5">Sistem terpadu Penerimaan Siswa Baru SMK Ester</p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h5>Pendaftaran Online</h5>
                    <p class="text-muted">
                        Pendaftaran akun dan pengisian formulir calon siswa dilakukan secara online.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📂</div>
                    <h5>Upload Berkas</h5>
                    <p class="text-muted">
                        Upload dokumen persyaratan pendaftaran langsung melalui sistem.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🎓</div>
                    <h5>Pengumuman</h5>
                    <p class="text-muted">
                        Informasi hasil seleksi PSB SMK Ester dapat dipantau secara realtime.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-center">
    <div class="container">
        <p class="mb-0">
            © 2026 <strong>PSB SMK Ester</strong> — Sistem Penerimaan Siswa Baru
        </p>
    </div>
</footer>

</body>
</html>
