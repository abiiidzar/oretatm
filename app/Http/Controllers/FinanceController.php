<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        // Filter by bulan/tahun
        $bulan = $request->query('bulan', now()->month);
        $tahun = $request->query('tahun', now()->year);

        $pemasukan = Keuangan::pemasukan()
            ->byBulan($bulan, $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        $pengeluaran = Keuangan::pengeluaran()
            ->byBulan($bulan, $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        $ringkasan = Keuangan::getRingkasanBulanan($bulan, $tahun);
        $saldoTotal = Keuangan::getSaldo();

        // Data untuk chart
        $chartData = $this->getChartData($tahun);

        return view('finance.index', compact(
            'pemasukan',
            'pengeluaran',
            'ringkasan',
            'saldoTotal',
            'bulan',
            'tahun',
            'chartData'
        ));
    }

    private function getChartData($tahun)
    {
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $ringkasan = Keuangan::getRingkasanBulanan($i, $tahun);
            $data['bulan'][] = \Carbon\Carbon::create()->month($i)->format('F');
            $data['pemasukan'][] = $ringkasan['pemasukan'];
            $data['pengeluaran'][] = $ringkasan['pengeluaran'];
        }

        return $data;
    }
}
