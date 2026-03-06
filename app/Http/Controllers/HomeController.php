<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\ProgramKerja;
use App\Models\Event;
use App\Models\Anggota;
use App\Models\Keuangan;
use App\Models\Galeri;
use Illuminate\Http\Request;
use App\Models\StrukturOrganisasi;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 artikel terbaru
        $artikels = Artikel::with('user')
            ->where('is_published', true)
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Ambil program unggulan (program yang sedang berlangsung)
        $programs = ProgramKerja::where('is_active', true)
            ->where('status', 'berlangsung')
            ->limit(4)
            ->get();

        // Ambil event mendatang
        $events = Event::where('is_active', true)
            ->where('tanggal_mulai', '>', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(3)
            ->get();

        // Statistik
        $totalstrukturOrganisasi = StrukturOrganisasi::where('is_active', true)->count();        // $totalAnggota = Anggota::where('status', 'disetujui')->count();
        $totalKegiatan = ProgramKerja::where('status', 'selesai')->count();
        $programAktif = ProgramKerja::where('status', 'berlangsung')->count();
        $tahunBerdiri = 2020; // Sesuaikan dengan tahun berdiri organisasi

        // Total Kas
        $totalKas = Keuangan::where('tipe', 'pemasukan')->sum('jumlah') -
                    Keuangan::where('tipe', 'pengeluaran')->sum('jumlah');

        // Galeri terbaru untuk preview
        $galeri = Galeri::where('is_active', true)
            ->latest()
            ->limit(6)
            ->get();

        return view('home.index', compact(
            'totalstrukturOrganisasi',
            'artikels',
            'programs',
            'events',
            'totalKegiatan',
            'programAktif',
            'tahunBerdiri',
            'totalKas',
            'galeri'
        ));
    }
}
