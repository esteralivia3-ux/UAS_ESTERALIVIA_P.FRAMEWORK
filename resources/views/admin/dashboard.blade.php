@extends('layouts.app')

@section('content')
<h3 class="mb-4">Dashboard Admin PSB</h3>

<div class="row mb-4">

    <!-- PENDING -->
    <div class="col-md-3">
        <div class="card shadow border-warning text-center">
            <div class="card-body">
                <h6 class="text-warning">Pending</h6>
                <h2>{{ $pendingCount }}</h2>
                <a href="/admin/pendaftar/pending" class="btn btn-warning btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

    <!-- LULUS -->
    <div class="col-md-3">
        <div class="card shadow border-success text-center">
            <div class="card-body">
                <h6 class="text-success">Lulus</h6>
                <h2>{{ $lulusCount }}</h2>
                <a href="/admin/pendaftar/lulus" class="btn btn-success btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

    <!-- CADANGAN -->
    <div class="col-md-3">
        <div class="card shadow border-primary text-center">
            <div class="card-body">
                <h6 class="text-primary">Cadangan</h6>
                <h2>{{ $cadanganCount }}</h2>
                <a href="/admin/pendaftar/cadangan" class="btn btn-primary btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

    <!-- DITOLAK -->
    <div class="col-md-3">
        <div class="card shadow border-danger text-center">
            <div class="card-body">
                <h6 class="text-danger">Ditolak</h6>
                <h2>{{ $ditolakCount }}</h2>
                <a href="/admin/pendaftar/ditolak" class="btn btn-danger btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

</div>

<!-- 🔥 TOMBOL LAPORAN -->
<div class="card shadow">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5>Laporan & Rekap Data</h5>
            <small class="text-muted">
                Rekap seluruh hasil seleksi siswa
            </small>
        </div>

        <a href="/admin/laporan" class="btn btn-dark">
            📊 Lihat Laporan
        </a>
    </div>
</div>

@endsection
