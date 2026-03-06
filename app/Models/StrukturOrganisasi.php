<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'deskripsi',
        'urutan',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];
    public function TotalsStrukturOrganisasi()
    {
        return $this->hasMany(StrukturOrganisasi::class);
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
