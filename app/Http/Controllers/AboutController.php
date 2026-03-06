<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\StrukturOrganisasi as Struktur;

class AboutController extends Controller
{
    public function index()
    {
        $sejarah = "ORETA (Organisasi Remaja Tanah Nyaring) didirikan pada tahun 2020 oleh sekelompok pemuda-pemudi Jorong Tanah Nyaring yang memiliki kepedulian terhadap pengembangan potensi remaja dan pembangunan jorong. Berawal dari kegiatan keagamaan rutin, organisasi ini berkembang menjadi wadah berbagai kegiatan positif bagi remaja.";

        $tujuan = [
            'Menampung dan menyalurkan aspirasi pemuda-pemudi Tanah Nyaring',
            'Mengembangkan potensi dan kreativitas remaja melalui berbagai kegiatan',
            'Menjaga dan memperkuat nilai-nilai keagamaan dan kebersamaan',
            'Meningkatkan peran serta pemuda dalam pembangunan jorong',
            'Menciptakan generasi muda yang berakhlak mulia dan berdaya saing'
        ];

        $struktur = StrukturOrganisasi::where('is_active', true)
            ->orderBy('urutan')
            ->get();
        $totalstrukturOrganisasi = StrukturOrganisasi::where('is_active', true)->count();

        return view('about.index', compact('sejarah', 'tujuan', 'struktur', 'totalstrukturOrganisasi'));
    }
}
