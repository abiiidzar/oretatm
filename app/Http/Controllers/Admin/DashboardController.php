<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Artikel;
use App\Models\Event;
use App\Models\Keuangan;
use App\Models\Message;
use App\Models\ProgramKerja;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();
        $anggotaPending = Anggota::pending()->count();
        $totalArtikel = Artikel::count();
        $artikelPublished = Artikel::where('is_published', true)->count();
        $totalProgram = ProgramKerja::count();
        $programAktif = ProgramKerja::where('status', 'berlangsung')->count();
        $totalEvent = Event::count();
        $eventMendatang = Event::upcoming()->count();
        $pesanUnread = Message::unread()->count();

        // Keuangan
        $saldo = Keuangan::getSaldo();
        $pemasukanBulanIni = Keuangan::pemasukan()
            ->byBulan(now()->month, now()->year)
            ->sum('jumlah');
        $pengeluaranBulanIni = Keuangan::pengeluaran()
            ->byBulan(now()->month, now()->year)
            ->sum('jumlah');

        // Data untuk chart
        $chartData = $this->getChartData();

        // Aktivitas terbaru
        $aktivitasTerbaru = [
            'anggota' => Anggota::latest()->limit(5)->get(),
            'artikel' => Artikel::with('user')->latest()->limit(5)->get(),
            'pesan' => Message::latest()->limit(5)->get(),
        ];

        return view('admin.dashboard', compact(
            'totalAnggota',
            'anggotaPending',
            'totalArtikel',
            'artikelPublished',
            'totalProgram',
            'programAktif',
            'totalEvent',
            'eventMendatang',
            'pesanUnread',
            'saldo',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'chartData',
            'aktivitasTerbaru'
        ));
    }

    private function getChartData()
    {
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $data['bulan'][] = \Carbon\Carbon::create()->month($i)->format('M');
            $data['anggota'][] = Anggota::whereMonth('created_at', $i)
                ->whereYear('created_at', now()->year)
                ->count();
            $data['pemasukan'][] = Keuangan::pemasukan()
                ->whereMonth('tanggal', $i)
                ->whereYear('tanggal', now()->year)
                ->sum('jumlah');
            $data['pengeluaran'][] = Keuangan::pengeluaran()
                ->whereMonth('tanggal', $i)
                ->whereYear('tanggal', now()->year)
                ->sum('jumlah');
        }

        return $data;
    }
}
