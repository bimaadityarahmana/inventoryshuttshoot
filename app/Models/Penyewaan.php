<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    use HasFactory;

    protected $table = 'penyewaan';

    protected $fillable = [
        'nama_peminjam',
        'barang_id',
        'jumlah',
        'tanggal_sewa',
        'tanggal_kembali',
        'status',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function getStatusBadge()
    {
        return match($this->status) {
            'dipinjam' => '<span class="badge bg-warning">Dipinjam</span>',
            'dikembalikan' => '<span class="badge bg-success">Dikembalikan</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
