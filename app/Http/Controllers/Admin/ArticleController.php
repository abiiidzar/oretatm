<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index()
    {
        $artikels = Artikel::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.articles.index', compact('artikels'));
    }

    public function create()
    {
        $kategoris = ['Berita', 'Pengumuman', 'Kegiatan', 'Artikel'];
        return view('admin.articles.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'required|string',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('gambar');
        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($request->judul);

        if (!$request->has('is_published')) {
            $data['is_published'] = false;
        }

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $filename = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('uploads/artikel'), $filename);
            $data['gambar'] = 'uploads/artikel/' . $filename;
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        $kategoris = ['Berita', 'Pengumuman', 'Kegiatan', 'Artikel'];
        return view('admin.articles.edit', compact('artikel', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'required|string',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('gambar');
        $data['slug'] = Str::slug($request->judul);

        if (!$request->has('is_published')) {
            $data['is_published'] = false;
        }

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            // Delete old gambar
            if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
                unlink(public_path($artikel->gambar));
            }

            $gambar = $request->file('gambar');
            $filename = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('uploads/artikel'), $filename);
            $data['gambar'] = 'uploads/artikel/' . $filename;
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        // Delete gambar
        if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
            unlink(public_path($artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function togglePublish($id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->is_published = !$artikel->is_published;

        if ($artikel->is_published && !$artikel->published_at) {
            $artikel->published_at = now();
        }

        $artikel->save();

        return redirect()->back()
            ->with('success', 'Status artikel berhasil diubah.');
    }
}
