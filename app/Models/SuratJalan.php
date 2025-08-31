<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratJalan extends Model
{
    use HasFactory;

    protected $table = 'surat_jalan';

    protected $fillable = [
        'nama_event',
        'deskripsi_event',
        'tanggal_event',
        'lokasi_event',
        'crew_berangkat',
    ];

    protected $casts = [
        'tanggal_event' => 'date',
        'crew_berangkat' => 'array', // Cast crew_berangkat sebagai array
    ];

    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'surat_jalan_barang')
                    ->withPivot('jumlah', 'keterangan')
                    ->withTimestamps();
    }

    public function getCrewListAttribute()
    {
        return is_array($this->crew_berangkat) 
            ? implode(', ', $this->crew_berangkat)
            : $this->crew_berangkat;
    }

    public function getTotalBarangAttribute()
    {
        return $this->barangs->sum('pivot.jumlah');
    }
}
