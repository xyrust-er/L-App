@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        <!-- Kartu Total Pelanggan -->
        <div class="col-xxl-3 col-md-6">
            <div class="card info-card sales-card">
                <div class="card-body">
                    <h5 class="card-title">Total Pelanggan</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="ps-3">
                            <h6>{{ $totalPelanggan }}</h6>
                            <span class="text-muted small pt-2 ps-1">Pelanggan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- End Kartu -->

        <!-- Kartu Total Pendapatan -->
        <div class="col-xxl-3 col-md-6">
            <div class="card info-card">
                <div class="card-body">
                    <h5 class="card-title">Total Pendapatan</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e0f8e9;">
                            <i class="bi bi-cash-stack" style="color: #2eca6a;"></i>
                        </div>
                        <div class="ps-3">
                            <h6>{{ 'Rp ' . number_format($totalPendapatan, 0, ',', '.') }}</h6>
                            <span class="text-muted small pt-2 ps-1">Dari Semua Transaksi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- End Kartu -->

        
        <div class="col-xxl-3 col-md-6">
            <div class="card info-card text-bg-success"> 
                <div class="card-body">
                    <h5 class="card-title text-white">Tagihan Lunas</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-white text-success">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="text-white">{{ $tagihanLunas }}</h6>
                            <span class="text-white-50 small pt-2 ps-1">Transaksi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- End Kartu -->

        
        <div class="col-xxl-3 col-md-6">
            <div class="card info-card text-bg-danger">
                <div class="card-body">
                    <h5 class="card-title text-white">Belum Lunas</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-white text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="text-white">{{ $tagihanBelumLunas }}</h6>
                            <span class="text-white-50 small pt-2 ps-1">Tagihan Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- End Kartu -->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card recent-sales overflow-auto">
                <div class="card-body">
                    <h5 class="card-title">Riwayat Pembayaran Terbaru</h5>
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Pelanggan</th>
                                <th scope="col">Bulan Tagihan</th>
                                <th scope="col">Total Bayar</th>
                                <th scope="col">Tanggal Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembayaranTerakhir as $pembayaran)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $pembayaran->tagihan->user->nama_lengkap }}</td>
                                <td>{{ $pembayaran->tagihan->bulan }} {{ $pembayaran->tagihan->tahun }}</td>
                                <td>Rp {{ number_format($pembayaran->total_akhir, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->translatedFormat('d F Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data pembayaran.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
