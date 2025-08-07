<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan yang dinamis dan bisa dicetak.
     */
    /**
     * @param Request $request
     * 
     * @return [type]
     */
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('F'));
        $tahun = $request->input('tahun', date('Y'));

        $tagihans = Tagihan::with('user')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        // Hitung statistik 
        
        $totalPendapatan = $tagihans->where('status', 'Sudah Dibayar')->sum('total_bayar');
        $jumlahLunas = $tagihans->where('status', 'Sudah Dibayar')->count();
        $jumlahBelumLunas = $tagihans->where('status', 'Belum Dibayar')->count();

        // Daftar bulan untuk dropdown filter.
        $daftarBulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
            'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        // Kirim semua data yang sudah dihitung ke view.
        return view('admin.laporan.index', compact(
            'tagihans',
            'bulan',
            'tahun',
            'totalPendapatan',
            'jumlahLunas',
            'jumlahBelumLunas',
            'daftarBulan'
        ));
    }
}
