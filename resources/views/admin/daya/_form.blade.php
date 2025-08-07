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
    <label for="daya" class="col-sm-2 col-form-label">Daya (Contoh: 900 VA)</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="daya" name="daya" value="{{ old('daya', $daya->daya ?? '') }}" required>
    </div>
</div>
<div class="row mb-3">
    <label for="tarif_per_kwh" class="col-sm-2 col-form-label">Tarif per kWh (Rp)</label>
    <div class="col-sm-10">
        <input type="number" class="form-control" id="tarif_per_kwh" name="tarif_per_kwh" value="{{ old('tarif_per_kwh', $daya->tarif_per_kwh ?? '') }}" required>
    </div>
</div>

<div class="row mb-3">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn btn-primary">Simpan Data</button>
        <a href="{{ route('admin.daya.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</div>
