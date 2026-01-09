@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Dashboard Calon Siswa</h3>
</div>

<div class="row">

    <!-- KARTU STATUS -->
    <div class="col-md-4">
        <div class="card shadow mb-3
            @if(empty($pendaftaran))
                border-secondary
            @elseif($pendaftaran->status == 'pending')
                border-warning
            @elseif($pendaftaran->status == 'lulus')
                border-success
            @elseif($pendaftaran->status == 'cadangan')
                border-info
            @elseif($pendaftaran->status == 'ditolak')
                border-danger
            @endif
        ">
            <div class="card-body">
                <h5>Status Pendaftaran</h5>

                @if(empty($pendaftaran))
                    <span class="badge bg-secondary">
                        Belum Mendaftar
                    </span>

                @elseif($pendaftaran->status == 'pending')
                    <span class="badge bg-warning text-dark">
                        Menunggu Verifikasi Admin
                    </span>

                @elseif($pendaftaran->status == 'lulus')
                    <span class="badge bg-success">
                        🎉 Selamat! Anda LULUS
                    </span>
                    <p class="mt-2 text-success">
                        Silakan menunggu informasi daftar ulang dari sekolah.
                    </p>

                @elseif($pendaftaran->status == 'cadangan')
                    <span class="badge bg-info text-dark">
                        ℹ️ Anda CADANGAN
                    </span>
                    <p class="mt-2 text-muted">
                        Harap menunggu pengumuman lanjutan dari pihak sekolah.
                    </p>

                @elseif($pendaftaran->status == 'ditolak')
                    <span class="badge bg-danger">
                        ❌ Maaf, Anda DITOLAK
                    </span>
                    <p class="mt-2 text-danger">
                        Terima kasih telah mendaftar di PSB SMK Jaya.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- KARTU AKSI -->
    <div class="col-md-8">
        <div class="card shadow mb-3">
            <div class="card-body">
                <h5>Aksi</h5>

                @if(empty($pendaftaran))
                    <!-- BELUM DAFTAR -->
                    <a href="/form-pendaftaran" class="btn btn-success mt-2">
                        Isi Formulir Pendaftaran
                    </a>
                @else
                    <!-- SUDAH DAFTAR -->
                    <a href="/form-pendaftaran/edit" class="btn btn-primary mt-2">
                        Lihat / Edit Formulir
                    </a>

                    <a href="/upload-berkas" class="btn btn-info mt-2">
                        Upload Berkas
                    </a>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection
