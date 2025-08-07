@extends('layouts.app')

@section('title', 'Buat Tagihan Baru')

@section('content')
<div class="pagetitle">
    <h1>Buat Tagihan Baru</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.tagihan.index') }}">Data Tagihan</a></li>
            <li class="breadcrumb-item active">Buat Baru</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Tagihan</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.tagihan.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <label for="user_id" class="col-sm-2 col-form-label">Pelanggan</label>
                            <div class="col-sm-10">
                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="">Pilih Pelanggan...</option>
                                    @foreach ($pelanggans as $pelanggan)
                                        <option value="{{ $pelanggan->id }}" {{ old('user_id') == $pelanggan->id ? 'selected' : '' }}>
                                            {{ $pelanggan->nama_lengkap }} (No: {{ $pelanggan->nomor_meteran }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="bulan" class="col-sm-2 col-form-label">Periode</label>
                            <div class="col-sm-5">
                                <select class="form-select" id="bulan" name="bulan" required>
                                    <option value="Januari" @if(old('bulan') == 'Januari' || date('F') == 'January') selected @endif>Januari</option>
                                    <option value="Februari" @if(old('bulan') == 'Februari' || date('F') == 'February') selected @endif>Februari</option>
                                    <option value="Maret" @if(old('bulan') == 'Maret' || date('F') == 'March') selected @endif>Maret</option>
                                    <option value="April" @if(old('bulan') == 'April' || date('F') == 'April') selected @endif>April</option>
                                    <option value="Mei" @if(old('bulan') == 'Mei' || date('F') == 'May') selected @endif>Mei</option>
                                    <option value="Juni" @if(old('bulan') == 'Juni' || date('F') == 'June') selected @endif>Juni</option>
                                    <option value="Juli" @if(old('bulan') == 'Juli' || date('F') == 'July') selected @endif>Juli</option>
                                    <option value="Agustus" @if(old('bulan') == 'Agustus' || date('F') == 'August') selected @endif>Agustus</option>
                                    <option value="September" @if(old('bulan') == 'September' || date('F') == 'September') selected @endif>September</option>
                                    <option value="Oktober" @if(old('bulan') == 'Oktober' || date('F') == 'October') selected @endif>Oktober</option>
                                    <option value="November" @if(old('bulan') == 'November' || date('F') == 'November') selected @endif>November</option>
                                    <option value="Desember" @if(old('bulan') == 'Desember' || date('F') == 'December') selected @endif>Desember</option>
                                </select>
                            </div>
                            <div class="col-sm-5">
                                <input type="number" class="form-control" id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="meter_awal" class="col-sm-2 col-form-label">Meter Awal (kWh)</label>
                            <div class="col-sm-5">
                                <input type="number" step="0.01" class="form-control" id="meter_awal" name="meter_awal" value="{{ old('meter_awal') }}" required>
                            </div>
                            <label for="meter_akhir" class="col-sm-2 col-form-label text-sm-end">Meter Akhir (kWh)</label>
                            <div class="col-sm-3">
                                <input type="number" step="0.01" class="form-control" id="meter_akhir" name="meter_akhir" value="{{ old('meter_akhir') }}" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">Buat Tagihan</button>
                                <a href="{{ route('admin.tagihan.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
