<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Artikel::with('user')
            ->where('is_published', true);

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        $artikels = $query->latest('published_at')->paginate(9);

        $kategoris = Artikel::where('is_published', true)
            ->select('kategori')
            ->distinct()
            ->get()
            ->pluck('kategori');

        $populer = Artikel::where('is_published', true)
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        return view('articles.index', compact('artikels', 'kategoris', 'populer'));
    }

    public function show($slug)
    {
        $artikel = Artikel::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment views
        $artikel->increment('views');

        $artikelLain = Artikel::where('is_published', true)
            ->where('id', '!=', $artikel->id)
            ->where('kategori', $artikel->kategori)
            ->limit(3)
            ->get();

        return view('articles.show', compact('artikel', 'artikelLain'));
    }
}
