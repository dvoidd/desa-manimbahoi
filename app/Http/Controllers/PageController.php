<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\Berita;
use App\Models\Umkm;
use App\Models\Infografis;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $dataWisata = Wisata::latest()->take(4)->get();
        $dataBerita = Berita::latest('tanggal_terbit')->take(3)->get();
        return view('welcome', [
            'semuaWisata' => $dataWisata,
            'semuaBerita' => $dataBerita,
        ]);
    }
    public function profilDesa()
    {
        return view('profil');
    }
    public function sejarah()
    {
        return view('sejarah');
    }
    public function wisata()
    {
        $semuaWisata = Wisata::latest()->get(); // Ambil semua data wisata, urutkan dari yang terbaru
        return view('wisata', ['semuaWisata' => $semuaWisata]);
    }
    public function berita()
    {
        $semuaBerita = Berita::latest('tanggal_terbit')->get();
        return view('berita', ['semuaBerita' => $semuaBerita]);
    }
    public function umkm()
    {
        $semuaUmkm = Umkm::latest()->get();
        return view('umkm', ['semuaUmkm' => $semuaUmkm]);
    }
    public function infografis()
    {
        $semuaInfografis = Infografis::latest()->get();
        return view('infografis', ['semuaInfografis' => $semuaInfografis]);
    }
    public function ebook()
    {
        return view('ebook');
    }
    public function anggaran()
    {
        return view('anggaran');
    }
    public function strukturDesa()
    {
        return view('struktur');
    }
    public function layananSurat()
    {
        return view('layanan-surat');
    }
    public function kritikSaran()
    {
        return view('kritik-saran');
    }


    // Tambahkan method lain di sini jika diperlukan
}
