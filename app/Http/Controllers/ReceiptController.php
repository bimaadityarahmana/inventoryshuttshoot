<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show($id)
    {
        $penyewaan = Penyewaan::with('barang.kategori')->findOrFail($id);
        return view('receipt.show', compact('penyewaan'));
    }
}
