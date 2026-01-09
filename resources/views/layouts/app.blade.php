<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | PSB SMK Ester</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* WARNA SAMA PERSIS DENGAN LANDING */
            --primary: #2563eb;
            --secondary: #6366f1;
            --dark: #0f172a;
            --light-bg: #f8fafc;
        }

        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            display: flex;
            flex-direction: column;
            color: #334155;
        }

        /* TOPBAR */
        .topbar {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            padding: 14px 0;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
        }

        .app-title {
            font-weight: 800;
            font-size: 20px;
            color: #ffffff;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .app-title span {
            color: #c7d2fe;
        }

        .content-wrapper {
            flex: 1;
        }

        /* LOGOUT BUTTON */
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.4);
            font-size: 13px;
            padding: 6px 18px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #ffffff;
            color: var(--primary);
            transform: translateY(-1px);
        }

        /* FOOTER */
        footer {
            background: var(--dark);
            color: #cbd5f5;
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="app-title">
            PSB <span>SMK</span> Ester
        </div>

        <form action="/logout" method="POST" class="m-0">
            @csrf
            <button class="btn btn-logout fw-semibold">
                Logout
            </button>
        </form>
    </div>
</div>

<!-- CONTENT -->
<div class="content-wrapper">
    <div class="container my-4">
        @yield('content')
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center py-3">
    © 2026 <strong>PSB SMK Ester</strong> — Sistem Penerimaan Siswa Baru
</footer>

</body>
</html>
