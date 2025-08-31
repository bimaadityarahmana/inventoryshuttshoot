<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function kategori()
    {
        $kategoris = Kategori::all();
        return view('master.kategori', compact('kategoris'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('master.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function updateKategori(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('master.kategori')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroyKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        
        // Check if category is being used by any barang
        if ($kategori->barangs()->count() > 0) {
            return redirect()->route('master.kategori')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang!');
        }

        $kategori->delete();
        return redirect()->route('master.kategori')->with('success', 'Kategori berhasil dihapus!');
    }
}
