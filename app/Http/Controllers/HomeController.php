<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $artikelTerbaru = Artikel::with(['kategori', 'user'])
            ->where('is_active', 1)
            ->latest()
            ->take(6)
            ->get();

        $artikelPopuler = Artikel::with(['kategori', 'user'])
            ->where('is_active', 1)
            ->orderBy('views', 'desc')
            ->take(6)
            ->get();

        $kategoris = Kategori::withCount(['artikels' => function($query) {
            $query->where('is_active', 1);
        }])->get();


        return view('home', compact(
            'artikelTerbaru',
            'artikelPopuler',
            'kategoris',
        ));
    }

    public function showArtikel($slug)
    {
        $artikel = Artikel::with(['kategori', 'subKategori', 'user'])
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        // Increment views
        $artikel->increment('views');

        $artikelTerbaru = Artikel::with(['kategori', 'user'])
            ->where('is_active', 1)
            ->where('id', '!=', $artikel->id)
            ->latest()
            ->take(5)
            ->get();

        return view('artikel.show', compact('artikel', 'artikelTerbaru'));
    }

    public function kategori($slug)
    {
        $kategori = Kategori::where('slug', $slug)->firstOrFail();
        
        $artikels = Artikel::with(['kategori', 'user'])
            ->where('kategori_id', $kategori->id)
            ->where('is_active', 1)
            ->latest()
            ->paginate(12);

        return view('artikel.kategori', compact('kategori', 'artikels'));
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $artikels = Artikel::with(['kategori', 'user'])
            ->where('is_active', 1)
            ->where(function($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12);

        return view('artikel.search', compact('artikels', 'search'));
    }
}
