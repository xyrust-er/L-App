<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Daya;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'pelanggan');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor_meteran', 'like', '%' . $request->search . '%');
            });
        }

        $pelanggans = $query->latest()->paginate(10);
        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    /**
     * Menampilkan form untuk membuat pelanggan baru.
     */
    public function create()
    {
        $dayas = Daya::all();
        return view('admin.pelanggan.create', compact('dayas'));
    }

    /**
     * Menyimpan pelanggan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'min:8'],
            'nomor_meteran' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'id_daya' => ['required', 'exists:dayas,id'],
            'alamat' => ['required', 'string'],
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'nomor_meteran' => $request->nomor_meteran,
            'id_daya' => $request->id_daya,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
        ]);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data pelanggan.
     */
    public function edit(User $pelanggan)
    {
        $dayas = Daya::all();
        return view('admin.pelanggan.edit', compact('pelanggan', 'dayas'));
    }

    /**
     * Memperbarui data pelanggan di database.
     */
    public function update(Request $request, User $pelanggan)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $pelanggan->id],
            'password' => ['nullable', 'string', 'min:8'], // Boleh kosong
            'nomor_meteran' => ['required', 'string', 'max:255', 'unique:users,nomor_meteran,' . $pelanggan->id],
            'id_daya' => ['required', 'exists:dayas,id'],
            'alamat' => ['required', 'string'],
        ]);

        $data = $request->except('password');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pelanggan->update($data);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus data pelanggan dari database.
     */
    public function destroy(User $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('admin.pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
