<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Daya;
use Illuminate\Http\Request;

class DayaController extends Controller
{
    /**
     * Menampilkan daftar semua daya dan tarif.
     */
    public function index()
    {
        $dayas = Daya::orderBy('daya', 'asc')->paginate(10);
        return view('admin.daya.index', compact('dayas'));
    }

    /**
     * menambah daya baru.
     */
    public function create()
    {
        return view('admin.daya.create');
    }

    /**
     * Menyimpan daya baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'daya' => 'required|string|max:255|unique:dayas,daya',
            'tarif_per_kwh' => 'required|integer|min:0',
        ]);

        Daya::create($request->all());

        return redirect()->route('admin.daya.index')->with('success', 'Daya dan tarif baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit daya.
     */
    public function edit(Daya $daya)
    {
        return view('admin.daya.edit', compact('daya'));
    }

    /**
     * Memperbarui data daya di database.
     */
    public function update(Request $request, Daya $daya)
    {
        $request->validate([
            'daya' => 'required|string|max:255|unique:dayas,daya,' . $daya->id,
            'tarif_per_kwh' => 'required|integer|min:0',
        ]);

        $daya->update($request->all());

        return redirect()->route('admin.daya.index')->with('success', 'Data daya berhasil diperbarui.');
    }

    /**
     * Menghapus data daya.
     */
    public function destroy(Daya $daya)
    {
        if ($daya->users()->count() > 0) {
            return redirect()->route('admin.daya.index')->with('error', 'Gagal menghapus! Masih ada pelanggan yang menggunakan daya ini.');
        }

        $daya->delete();
        return redirect()->route('admin.daya.index')->with('success', 'Data daya berhasil dihapus.');
    }
}
