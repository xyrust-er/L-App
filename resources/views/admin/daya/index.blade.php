@extends('layouts.app')

@section('title', 'Manajemen Daya & Tarif')

@section('content')
<div class="pagetitle">
    <h1>Manajemen Daya & Tarif</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Daya & Tarif</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Daya & Tarif per kWh</h5>
                    <a href="{{ route('admin.daya.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Data Baru</a>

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

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Daya</th>
                                <th scope="col">Tarif per kWh</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dayas as $daya)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $daya->daya }}</td>
                                <td>Rp {{ number_format($daya->tarif_per_kwh, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('admin.daya.edit', $daya->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('admin.daya.destroy', $daya->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data daya.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $dayas->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
