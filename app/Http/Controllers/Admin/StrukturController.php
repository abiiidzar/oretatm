<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StrukturController extends Controller
{
    public function index()
    {
        $strukturs = StrukturOrganisasi::orderBy('urutan')->get();
        return view('admin.struktur.index', compact('strukturs'));
    }

    public function create()
    {
        return view('admin.struktur.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('foto');

        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/struktur'), $filename);
            $data['foto'] = 'uploads/struktur/' . $filename;
        }

        StrukturOrganisasi::create($data);

        return redirect()->route('admin.struktur.index')
            ->with('success', 'Data struktur organisasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $struktur = StrukturOrganisasi::findOrFail($id);
        return view('admin.struktur.edit', compact('struktur'));
    }

    public function update(Request $request, $id)
    {
        $struktur = StrukturOrganisasi::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('foto');

        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old foto
            if ($struktur->foto && file_exists(public_path($struktur->foto))) {
                unlink(public_path($struktur->foto));
            }

            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/struktur'), $filename);
            $data['foto'] = 'uploads/struktur/' . $filename;
        }

        $struktur->update($data);

        return redirect()->route('admin.struktur.index')
            ->with('success', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $struktur = StrukturOrganisasi::findOrFail($id);

        // Delete foto
        if ($struktur->foto && file_exists(public_path($struktur->foto))) {
            unlink(public_path($struktur->foto));
        }

        $struktur->delete();

        return redirect()->route('admin.struktur.index')
            ->with('success', 'Data struktur organisasi berhasil dihapus.');
    }

    public function updateOrder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            StrukturOrganisasi::where('id', $id)->update(['urutan' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}
