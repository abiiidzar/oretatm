<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'gambar',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'penyelenggara',
        'is_active'
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_active' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            $event->slug = Str::slug($event->nama);
        });

        static::updating(function ($event) {
            $event->slug = Str::slug($event->nama);
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_mulai', '>', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('tanggal_mulai', '<=', now())
                     ->where('tanggal_selesai', '>=', now());
    }

    public function scopePast($query)
    {
        return $query->where('tanggal_selesai', '<', now());
    }

    public function getStatusAttribute()
    {
        $now = now();

        if ($this->tanggal_mulai > $now) {
            return 'akan_datang';
        } elseif ($this->tanggal_mulai <= $now && $this->tanggal_selesai >= $now) {
            return 'berlangsung';
        } else {
            return 'selesai';
        }
    }

    public function getCountdownAttribute()
    {
        if ($this->status == 'akan_datang') {
            return $this->tanggal_mulai->diffForHumans();
        }
        return null;
    }
}
