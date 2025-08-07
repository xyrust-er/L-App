<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TagihanController extends Controller
{
    // ... (fungsi index dan create tidak berubah)
    public function index(Request $request)
    {
        $query = Tagihan::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $tagihans = $query->latest()->paginate(10);
        return view('admin.tagihan.index', compact('tagihans'));
    }

    public function create()
    {
        $pelanggans = User::where('role', 'pelanggan')->orderBy('nama_lengkap')->get();
        return view('admin.tagihan.create', compact('pelanggans'));
    }


    

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => [
                'required', 
                'exists:users,id',
                // Aturan validasi : user_id harus unik untuk kombinasi bulan dan tahun yang sama.
                Rule::unique('tagihans')->where(function ($query) use ($request) {
                    return $query->where('bulan', $request->bulan)
                                 ->where('tahun', $request->tahun);
                }),
            ],
            'bulan' => ['required', 'string'],
            'tahun' => ['required', 'integer', 'min:2020'],
            'meter_awal' => ['required', 'numeric', 'min:0'],
            'meter_akhir' => ['required', 'numeric', 'gt:meter_awal'],
        ], [
            'user_id.unique' => 'Tagihan untuk pelanggan ini pada periode tersebut sudah ada.'
        ]);

        // Proses kalkulasi total tagihan
        $pelanggan = User::with('daya')->find($request->user_id);
        $tarif_per_kwh = $pelanggan->daya->tarif_per_kwh;
        $pemakaian = $request->meter_akhir - $request->meter_awal;
        $total_bayar = $pemakaian * $tarif_per_kwh;

        // Simpan data ke tabel 'tagihans'
        Tagihan::create([
            'user_id' => $request->user_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'meter_awal' => $request->meter_awal,
            'meter_akhir' => $request->meter_akhir,
            'total_bayar' => $total_bayar,
        ]);

        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    // ... (fungsi show, konfirmasiPembayaran, dan destroy)
    public function show(Tagihan $tagihan)
    {
        return view('admin.tagihan.show', compact('tagihan'));
    }

    public function konfirmasiPembayaran(Request $request, Tagihan $tagihan)
    {
        $tagihan->update(['status' => 'Sudah Dibayar']);
        $biaya_admin = 2500;
        Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'admin_id' => Auth::id(),
            'tanggal_pembayaran' => Carbon::now(),
            'biaya_admin' => $biaya_admin,
            'total_akhir' => $tagihan->total_bayar + $biaya_admin,
        ]);
        return redirect()->route('admin.tagihan.index')->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function destroy(Tagihan $tagihan)
    {
        if ($tagihan->status == 'Belum Dibayar') {
            $tagihan->delete();
            return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil dihapus.');
        }
        return redirect()->route('admin.tagihan.index')->with('error', 'Tagihan yang sudah lunas tidak dapat dihapus.');
    }
}
