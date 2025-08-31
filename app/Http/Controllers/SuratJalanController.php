<?php

namespace App\Http\Controllers;

use App\Models\SuratJalan;
use App\Models\Barang;
use Illuminate\Http\Request;

class SuratJalanController extends Controller
{
    public function index()
    {
        $suratJalan = SuratJalan::with('barangs')->orderBy('created_at', 'desc')->get();
        return view('suratjalan.index', compact('suratJalan'));
    }

    public function create()
    {
        $barangs = Barang::where('jumlah_barang', '>', 0)->get();
        return view('suratjalan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi_event' => 'nullable|string',
            'tanggal_event' => 'required|date',
            'lokasi_event' => 'required|string|max:255',
            'crew_berangkat' => 'required|array|min:1',
            'crew_berangkat.*' => 'required|string|max:255',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barangs,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
        ]);

        // Check stock availability for all items first
        foreach ($validated['barang_id'] as $index => $barangId) {
            $barang = Barang::findOrFail($barangId);
            $jumlahDiminta = $validated['jumlah'][$index];
            
            if ($barang->jumlah_barang < $jumlahDiminta) {
                return redirect()->back()
                    ->with('error', 'Stok barang "' . $barang->nama_barang . '" tidak cukup. Tersedia: ' . $barang->jumlah_barang . ' unit')
                    ->withInput();
            }
        }

        // Create surat jalan
        $suratJalan = SuratJalan::create([
            'nama_event' => $validated['nama_event'],
            'deskripsi_event' => $validated['deskripsi_event'],
            'tanggal_event' => $validated['tanggal_event'],
            'lokasi_event' => $validated['lokasi_event'],
            'crew_berangkat' => $validated['crew_berangkat'],
        ]);

        // Attach barang dengan pivot data dan update stok
        $barangData = [];
        foreach ($validated['barang_id'] as $index => $barangId) {
            $barang = Barang::findOrFail($barangId);
            $jumlahDiminta = $validated['jumlah'][$index];
            
            $barangData[$barangId] = [
                'jumlah' => $jumlahDiminta,
                'keterangan' => $validated['keterangan'][$index] ?? null,
            ];

            // Update stok barang
            $barang->decrement('jumlah_barang', $jumlahDiminta);
        }

        $suratJalan->barangs()->attach($barangData);

        return redirect()->route('suratjalan.index')
            ->with('success', 'Surat jalan berhasil dibuat!');
    }

    public function show($id)
    {
        $suratJalan = SuratJalan::with('barangs')->findOrFail($id);
        return view('suratjalan.show', compact('suratJalan'));
    }

    public function print($id)
    {
        $suratJalan = SuratJalan::with('barangs')->findOrFail($id);
        return view('suratjalan.print', compact('suratJalan'));
    }

    public function destroy($id)
    {
        $suratJalan = SuratJalan::with('barangs')->findOrFail($id);
        
        // Kembalikan stok barang sebelum menghapus
        foreach ($suratJalan->barangs as $barang) {
            $jumlah = $barang->pivot->jumlah;
            $barang->increment('jumlah_barang', $jumlah);
        }

        $suratJalan->barangs()->detach();
        $suratJalan->delete();

        return redirect()->route('suratjalan.index')
            ->with('success', 'Surat jalan berhasil dihapus!');
    }
}
