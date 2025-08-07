@extends('layouts.app')

@section('title', 'Data Tagihan')

@section('content')
<div class="pagetitle">
    <h1>Data Tagihan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Data Tagihan</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Tagihan</h5>
                    <a href="{{ route('admin.tagihan.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Buat Tagihan Baru</a>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <table class="table table-hover datatable">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Pelanggan</th>
                                <th scope="col">Bulan/Tahun</th>
                                <th scope="col">Total Bayar</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tagihans as $tagihan)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $tagihan->user->nama_lengkap }}</td>
                                <td>{{ $tagihan->bulan }} {{ $tagihan->tahun }}</td>
                                <td>Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</td>
                                <td>
                                    @if ($tagihan->status == 'Sudah Dibayar')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Belum Lunas</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($tagihan->status == 'Belum Dibayar')
                                    <form action="{{ route('admin.tagihan.konfirmasi', $tagihan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin mengonfirmasi pembayaran untuk tagihan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" title="Konfirmasi Pembayaran"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="{{ route('admin.tagihan.destroy', $tagihan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus tagihan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Tagihan"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @else
                                    <span class="badge bg-light text-dark">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data tagihan.</td>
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
