<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function viewLandingPage(){
        $beritaLatest = Berita::latest()->take(1)->get();
        $beritaOpinion = Berita::where('kategori_id', 1)->take(2)->get();
        $beritaFact = Berita::where('kategori_id', 2)->take(2)->get();
        return view('Pages.LandingPage', compact('beritaLatest', 'beritaOpinion', 'beritaFact'));
    }
}
