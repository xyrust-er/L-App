@extends('layouts.app')

@section('title', 'Laporan Tagihan')

@push('styles')
<style>
    @media print {
        /* Aturan @page untuk mengontrol margin halaman cetak */
        @page {
            size: A4;
            margin: 2cm;
        }

        .no-print, #header, #sidebar, .pagetitle, .footer, .back-to-top {
            display: none !important;
        }

        body {
            background: #fff !important; 
        }
        #main {
            margin: 0 !important;
            padding: 0 !important;
        }

     
        #section-to-print {
            position: static; 
            box-shadow: none;
            border: none;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }

        thead {
            display: table-header-group;
        }
        
        tr, td, th {
            page-break-inside: avoid;
        }
        
        h5, strong, span, td, th {
            color: #000 !important;
        }
        .badge {
            border: 1px solid #000;
            color: #000 !important;
            background-color: #fff !important;
        }
    }
</style>
@endpush

@section('content')
<div class="pagetitle no-print">
    <h1>Laporan Tagihan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Laporan</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="card no-print">
        <div class="card-body">
            <h5 class="card-title">Filter Laporan</h5>
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-3">
                <div class="col-md-5">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select id="bulan" name="bulan" class="form-select">
                        @foreach ($daftarBulan as $b)
                            <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="tahun" class="form-label">Tahun</label>
                    <input type="number" class="form-control" id="tahun" name="tahun" value="{{ $tahun }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="section-to-print">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Laporan Tagihan Bulan {{ $bulan }} Tahun {{ $tahun }}</h5>
                    <button onclick="window.print()" class="btn btn-success mb-3 no-print"><i class="bi bi-printer"></i> Cetak Laporan</button>
                </div>

                <div class="row mb-3">
                    <div class="col-4">
                        <div class="alert alert-success p-3">
                            <strong>Total Pendapatan (Lunas):</strong><br>
                            <span class="fs-5 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="alert alert-info p-3">
                            <strong>Tagihan Lunas:</strong><br>
                            <span class="fs-5 fw-bold">{{ $jumlahLunas }} Tagihan</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="alert alert-danger p-3">
                            <strong>Belum Lunas:</strong><br>
                            <span class="fs-5 fw-bold">{{ $jumlahBelumLunas }} Tagihan</span>
                        </div>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">No. Meteran</th>
                            <th scope="col">Total Bayar</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihans as $tagihan)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $tagihan->user->nama_lengkap }}</td>
                            <td>{{ $tagihan->user->nomor_meteran }}</td>
                            <td>Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                @if ($tagihan->status == 'Sudah Dibayar')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-danger">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data untuk periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
