<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Galeri::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        $kategoris = ['Kegiatan', 'Acara', 'Dokumentasi', 'Lainnya'];
        return view('admin.gallery.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|array',
            'gambar.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'required|string',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('gambar');
        $data['user_id'] = Auth::id();

        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
        foreach ($request->file('gambar') as $gambar) {

            $filename = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('uploads/galeri'), $filename);

            $data['gambar'] = 'uploads/galeri/' . $filename;

            Galeri::create($data);
        }
    }

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $gallery = Galeri::findOrFail($id);
        $kategoris = ['Kegiatan', 'Acara', 'Dokumentasi', 'Lainnya'];
        return view('admin.gallery.edit', compact('gallery', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Galeri::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'required|string',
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
            if ($gallery->gambar && file_exists(public_path($gallery->gambar))) {
                unlink(public_path($gallery->gambar));
            }

            $gambar = $request->file('gambar');
            $filename = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('uploads/galeri'), $filename);
            $data['gambar'] = 'uploads/galeri/' . $filename;
        }

        $gallery->update($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gallery = Galeri::findOrFail($id);

        // Delete gambar
        if ($gallery->gambar && file_exists(public_path($gallery->gambar))) {
            unlink(public_path($gallery->gambar));
        }

        $gallery->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}
