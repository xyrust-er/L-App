@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="pagetitle">
    <h1>Dashboard Saya</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">

            @php
                // Memfilter semua tagihan yang belum lunas
                $tagihanBelumLunas = $tagihans->where('status', 'Belum Dibayar');
                // Memfilter semua tagihan yang sudah lunas untuk riwayat
                $riwayatTagihan = $tagihans->where('status', 'Sudah Dibayar');
            @endphp

            <!-- Bagian Tagihan Aktif (Belum Dibayar) -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Tagihan Aktif (Belum Dibayar)</h5>

                    @forelse ($tagihanBelumLunas as $tagihan)
                        <div class="alert alert-danger d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="alert-heading">Tagihan {{ $tagihan->bulan }} {{ $tagihan->tahun }}</h6>
                                <p class="mb-0">Total: <strong>Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</strong></p>
                            </div>
                            <a href="https://api.whatsapp.com/send?phone={{ $nomor_admin_wa }}&text=Halo%20Admin,%20saya%20ingin%20membayar%20tagihan%20listrik%20bulan%20{{ urlencode($tagihan->bulan.' '.$tagihan->tahun) }}%20atas%20nama%20{{ urlencode(Auth::user()->nama_lengkap) }}%20dengan%20nomor%20meteran%20{{ Auth::user()->nomor_meteran }}."
                               target="_blank" class="btn btn-success">
                               <i class="bi bi-whatsapp"></i> Bayar Sekarang
                            </a>
                        </div>
                    @empty
                        <div class="alert alert-success">
                            <h6 class="alert-heading">Tidak Ada Tagihan Aktif</h6>
                            <p class="mb-0">Semua tagihan Anda sudah lunas. Terima kasih!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Riwayat Tagihan Lunas</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Periode</th>
                                <th scope="col">Total Bayar</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatTagihan as $tagihan)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $tagihan->bulan }} {{ $tagihan->tahun }}</td>
                                    <td>Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-success">Lunas</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada riwayat tagihan yang lunas.</td>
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
