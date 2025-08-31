<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penyewaan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function penyewaan()
    {
        $penyewaan = Penyewaan::with('barang')->orderBy('created_at', 'desc')->get();
        $barangs = Barang::where('jumlah_barang', '>', 0)->get();
        return view('transaksi.penyewaan', compact('penyewaan', 'barangs'));
    }

    public function storePenyewaan(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
        ]);

        // Check if enough stock is available
        $barang = Barang::findOrFail($validated['barang_id']);
        $jumlahTersedia = $barang->jumlah_barang;
        
        // Calculate how many are currently rented
        $jumlahDipinjam = Penyewaan::where('barang_id', $validated['barang_id'])
            ->where('status', 'dipinjam')
            ->sum('jumlah');
            
        $jumlahTersedia -= $jumlahDipinjam;
        
        if ($validated['jumlah'] > $jumlahTersedia) {
            return redirect()->back()
                ->with('error', 'Stok barang tidak cukup. Tersedia: ' . $jumlahTersedia . ' unit');
        }

        // Create new penyewaan record
        Penyewaan::create([
            'nama_peminjam' => $validated['nama_peminjam'],
            'barang_id' => $validated['barang_id'],
            'jumlah' => $validated['jumlah'],
            'tanggal_sewa' => $validated['tanggal_sewa'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => 'dipinjam',
        ]);

        return redirect()->route('transaksi.penyewaan')
            ->with('success', 'Transaksi penyewaan berhasil disimpan ke Daftar Transaksi Penyewaan!');
    }

    public function returnBarang($id)
    {
        $penyewaan = Penyewaan::findOrFail($id);
        $penyewaan->update(['status' => 'dikembalikan']);
        
        return redirect()->route('transaksi.penyewaan')
            ->with('success', 'Barang berhasil dikembalikan!');
    }
}
