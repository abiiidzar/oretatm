<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;

    protected $table = 'keuangans';

    protected $fillable = [
        'tipe',
        'kategori',
        'deskripsi',
        'jumlah',
        'tanggal',
        'bukti',
        'user_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2'
    ];

    const TIPE_PEMASUKAN = 'pemasukan';
    const TIPE_PENGELUARAN = 'pengeluaran';

    const KATEGORI = [
        'pemasukan' => [
            'Iuran Anggota',
            'Donasi',
            'Sponsorship',
            'Lain-lain'
        ],
        'pengeluaran' => [
            'Kegiatan',
            'Operasional',
            'Perlengkapan',
            'Konsumsi',
            'Transportasi',
            'Lain-lain'
        ]
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePemasukan($query)
    {
        return $query->where('tipe', self::TIPE_PEMASUKAN);
    }

    public function scopePengeluaran($query)
    {
        return $query->where('tipe', self::TIPE_PENGELUARAN);
    }

    public function scopeByBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)
                     ->whereYear('tanggal', $tahun);
    }

    public function scopeByTahun($query, $tahun)
    {
        return $query->whereYear('tanggal', $tahun);
    }

    public static function getSaldo()
    {
        $pemasukan = self::pemasukan()->sum('jumlah');
        $pengeluaran = self::pengeluaran()->sum('jumlah');

        return $pemasukan - $pengeluaran;
    }

    public static function getRingkasanBulanan($bulan, $tahun)
    {
        $pemasukan = self::pemasukan()->byBulan($bulan, $tahun)->sum('jumlah');
        $pengeluaran = self::pengeluaran()->byBulan($bulan, $tahun)->sum('jumlah');

        return [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pemasukan - $pengeluaran
        ];
    }
}
