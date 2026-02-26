<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = ProgramKerja::where('is_active', true)
            ->orderByRaw("FIELD(status, 'berlangsung', 'akan_datang', 'selesai')")
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(9);

        $kategori = [
            'semua' => $programs->count(),
            'akan_datang' => ProgramKerja::where('status', 'akan_datang')->count(),
            'berlangsung' => ProgramKerja::where('status', 'berlangsung')->count(),
            'selesai' => ProgramKerja::where('status', 'selesai')->count(),
        ];

        return view('program.index', compact('programs', 'kategori'));
    }

    public function show($slug)
    {
        $program = ProgramKerja::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $programLain = ProgramKerja::where('is_active', true)
            ->where('id', '!=', $program->id)
            ->limit(3)
            ->get();

        return view('program.show', compact('program', 'programLain'));
    }

    public function byStatus($status)
    {
        $programs = ProgramKerja::where('is_active', true)
            ->where('status', $status)
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(9);

        return view('program.index', compact('programs', 'status'));
    }
}
