<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganDashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $tagihans = $user->tagihan()
            ->latest('tahun')
            ->latest('bulan')
            ->get();

        $nomor_admin_wa = env('ADMIN_WHATSAPP_NUMBER', '6281234567890'); 

        return view('pelanggan.dashboard', compact('tagihans', 'nomor_admin_wa'));
    }
}
