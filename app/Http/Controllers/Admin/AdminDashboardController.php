<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Data
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $tagihanLunas = Tagihan::where('status', 'Sudah Dibayar')->count();
        $tagihanBelumLunas = Tagihan::where('status', 'Belum Dibayar')->count();

       
       
        $totalPendapatan = Pembayaran::sum('total_akhir');

        // Mengambil 5 pembayaran terakhir untuk ditampilkan di dashboard
        $pembayaranTerakhir = Pembayaran::with('tagihan.user')
            ->latest()
            ->take(5)
            ->get();

        // Kirim semua data, termasuk total pendapatan, ke view
        return view('admin.dashboard', compact(
            'totalPelanggan',
            'tagihanLunas',
            'tagihanBelumLunas',
            'totalPendapatan', 
            'pembayaranTerakhir'
        ));
    }
}
