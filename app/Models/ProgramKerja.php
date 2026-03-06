<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramKerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'icon',
        'gambar',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'is_active'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean'
    ];
    public function getStatusLabelAttribute()
{
    return match($this->status) {
        'akan_datang' => 'Akan Datang',
        'berlangsung' => 'Berlangsung',
        'selesai' => 'Selesai',
        default => ucfirst(str_replace('_', ' ', $this->status)),
    };
}
}
