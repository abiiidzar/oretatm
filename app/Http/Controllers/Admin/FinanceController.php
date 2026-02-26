<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Keuangan::with('user');

        // Filter by tipe
        if ($request->has('tipe') && $request->tipe != '') {
            $query->where('tipe', $request->tipe);
        }

        // Filter by bulan/tahun
        if ($request->has('bulan') && $request->bulan != '') {
            $query->whereMonth('tanggal', $request->bulan);
        }

        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('tanggal', $request->tahun);
        }

        $keuangans = $query->orderBy('tanggal', 'desc')->paginate(20);

        $ringkasan = [
            'total_pemasukan' => Keuangan::pemasukan()->sum('jumlah'),
            'total_pengeluaran' => Keuangan::pengeluaran()->sum('jumlah'),
            'saldo' => Keuangan::getSaldo(),
        ];

        $ringkasan_bulanan = Keuangan::getRingkasanBulanan(now()->month, now()->year);

        $kategoris = Keuangan::KATEGORI;

        return view('admin.finance.index', compact(
            'keuangans',
            'ringkasan',
            'ringkasan_bulanan',
            'kategoris'
        ));
    }

    public function create()
    {
        $kategoris = Keuangan::KATEGORI;
        return view('admin.finance.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'deskripsi' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('bukti');
        $data['user_id'] = Auth::id();

        // Handle bukti upload
        if ($request->hasFile('bukti')) {
            $bukti = $request->file('bukti');
            $filename = time() . '_' . $bukti->getClientOriginalName();
            $bukti->move(public_path('uploads/bukti'), $filename);
            $data['bukti'] = 'uploads/bukti/' . $filename;
        }

        Keuangan::create($data);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $keuangan = Keuangan::findOrFail($id);
        $kategoris = Keuangan::KATEGORI;
        return view('admin.finance.edit', compact('keuangan', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $keuangan = Keuangan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'deskripsi' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('bukti');

        // Handle bukti upload
        if ($request->hasFile('bukti')) {
            // Delete old bukti
            if ($keuangan->bukti && file_exists(public_path($keuangan->bukti))) {
                unlink(public_path($keuangan->bukti));
            }

            $bukti = $request->file('bukti');
            $filename = time() . '_' . $bukti->getClientOriginalName();
            $bukti->move(public_path('uploads/bukti'), $filename);
            $data['bukti'] = 'uploads/bukti/' . $filename;
        }

        $keuangan->update($data);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keuangan = Keuangan::findOrFail($id);

        // Delete bukti
        if ($keuangan->bukti && file_exists(public_path($keuangan->bukti))) {
            unlink(public_path($keuangan->bukti));
        }

        $keuangan->delete();

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $bulan = $request->query('bulan', now()->month);
        $tahun = $request->query('tahun', now()->year);

        $pemasukan = Keuangan::pemasukan()
            ->byBulan($bulan, $tahun)
            ->orderBy('tanggal')
            ->get();

        $pengeluaran = Keuangan::pengeluaran()
            ->byBulan($bulan, $tahun)
            ->orderBy('tanggal')
            ->get();

        $ringkasan = Keuangan::getRingkasanBulanan($bulan, $tahun);

        return view('admin.finance.report', compact(
            'pemasukan',
            'pengeluaran',
            'ringkasan',
            'bulan',
            'tahun'
        ));
    }
}
