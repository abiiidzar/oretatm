<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = ProgramKerja::orderByRaw("FIELD(status, 'berlangsung', 'akan_datang', 'selesai')")
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(10);

        return view('admin.program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.program.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:akan_datang,berlangsung,selesai',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('gambar');

        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $filename = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('uploads/program'), $filename);
            $data['gambar'] = 'uploads/program/' . $filename;
        }

        ProgramKerja::create($data);

        return redirect()->route('admin.program.index')
            ->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $program = ProgramKerja::findOrFail($id);
        return view('admin.program.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $program = ProgramKerja::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:akan_datang,berlangsung,selesai',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('gambar');

        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            // Delete old gambar
            if ($program->gambar && file_exists(public_path($program->gambar))) {
                unlink(public_path($program->gambar));
            }

            $gambar = $request->file('gambar');
            $filename = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('uploads/program'), $filename);
            $data['gambar'] = 'uploads/program/' . $filename;
        }

        $program->update($data);

        return redirect()->route('admin.program.index')
            ->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $program = ProgramKerja::findOrFail($id);

        // Delete gambar
        if ($program->gambar && file_exists(public_path($program->gambar))) {
            unlink(public_path($program->gambar));
        }

        $program->delete();

        return redirect()->route('admin.program.index')
            ->with('success', 'Program kerja berhasil dihapus.');
    }
}
