<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Galeri::with('user')
            ->where('is_active', true);

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        $galleries = $query->latest()->paginate(12);

        $kategoris = Galeri::where('is_active', true)
            ->select('kategori')
            ->distinct()
            ->get()
            ->pluck('kategori');

        return view('gallery.index', compact('galleries', 'kategoris'));
    }

    public function show($id)
    {
        $gallery = Galeri::with('user')
            ->where('is_active', true)
            ->findOrFail($id);

        $galleriesLain = Galeri::where('is_active', true)
            ->where('id', '!=', $gallery->id)
            ->where('kategori', $gallery->kategori)
            ->limit(6)
            ->get();

        return view('gallery.show', compact('gallery', 'galleriesLain'));
    }
}
