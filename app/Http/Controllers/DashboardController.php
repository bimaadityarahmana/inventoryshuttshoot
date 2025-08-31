<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penyewaan;
use App\Models\Kategori;
use App\Models\SuratJalan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get dashboard statistics
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalPenyewaan = Penyewaan::count();
        $penyewaanAktif = Penyewaan::where('status', 'dipinjam')->count();
        $penyewaanSelesai = Penyewaan::where('status', 'dikembalikan')->count();
        $totalSuratJalan = SuratJalan::count();
        
        // Get recent transactions
        $recentPenyewaan = Penyewaan::with('barang')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Get low stock items
        $lowStockItems = Barang::where('jumlah_barang', '<=', 5)
            ->orderBy('jumlah_barang', 'asc')
            ->limit(5)
            ->get();

        // Get recent surat jalan updates
        $recentSuratJalan = SuratJalan::with('barangs')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBarang',
            'totalKategori',
            'totalPenyewaan',
            'penyewaanAktif',
            'penyewaanSelesai',
            'totalSuratJalan',
            'recentPenyewaan',
            'lowStockItems',
            'recentSuratJalan'
        ));
    }
}
