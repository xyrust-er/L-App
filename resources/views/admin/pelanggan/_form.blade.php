{{-- File ini adalah partial form untuk create dan edit pelanggan --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row mb-3">
    <label for="nama_lengkap" class="col-sm-2 col-form-label">Nama Lengkap</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pelanggan->nama_lengkap ?? '') }}" required>
    </div>
</div>
<div class="row mb-3">
    <label for="email" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $pelanggan->email ?? '') }}" required>
    </div>
</div>

{{-- KOLOM PASSWORD BARU --}}
<div class="row mb-3">
    <label for="password" class="col-sm-2 col-form-label">Password</label>
    <div class="col-sm-10">
        <input type="password" class="form-control" id="password" name="password" {{ isset($pelanggan) ? '' : 'required' }}>
        @if (isset($pelanggan))
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
        @endif
    </div>
</div>
{{-- AKHIR KOLOM PASSWORD BARU --}}

<div class="row mb-3">
    <label for="nomor_meteran" class="col-sm-2 col-form-label">Nomor Meteran</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="nomor_meteran" name="nomor_meteran" value="{{ old('nomor_meteran', $pelanggan->nomor_meteran ?? '') }}" required>
    </div>
</div>
<div class="row mb-3">
    <label for="id_daya" class="col-sm-2 col-form-label">Daya</label>
    <div class="col-sm-10">
        <select class="form-select" id="id_daya" name="id_daya" required>
            <option value="">Pilih Daya...</option>
            @foreach ($dayas as $daya)
                <option value="{{ $daya->id }}" {{ old('id_daya', $pelanggan->id_daya ?? '') == $daya->id ? 'selected' : '' }}>
                    {{ $daya->daya }} (Rp {{ number_format($daya->tarif_per_kwh, 0, ',', '.') }}/kWh)
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
    <div class="col-sm-10">
        <textarea class="form-control" style="height: 100px" id="alamat" name="alamat" required>{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    </div>
</div>

<div class="row mb-3">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn btn-primary">Simpan Data</button>
        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</div>
