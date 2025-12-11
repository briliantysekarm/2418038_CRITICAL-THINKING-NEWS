<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function viewDashboard()
    {
        $beritaCount = Berita::count();
        $userCount = User::count();
        $kategoriCount = Kategori::count();

        return view('Pages.Adminsite.Dashboard', compact('beritaCount', 'userCount', 'kategoriCount'));
    }

    public function viewBerita()
    {
        if (Auth::user()->role == 'admin') {
            $berita = Berita::with('kategori')->get();
        } else {
            $berita = Berita::with('kategori')->where('user_id', Auth::user()->id)->get();
        }

        return view('Pages.Adminsite.DashboardBerita', compact('berita'));
    }

    public function viewTambahBerita()
    {
        $kategori = Kategori::all();

        return view('Pages.Adminsite.DashboardTambahBerita', compact('kategori'));
    }

    public function viewEditBerita($id)
    {
        $berita = Berita::find($id);
        $kategori = Kategori::all();

        return view('Pages.Adminsite.DashboardEditBerita', compact('berita', 'kategori'));
    }

    public function viewPengguna()
    {
        $user = User::all();

        return view('Pages.Adminsite.DashboardPengguna', compact('user'));
    }

    public function viewTambahPengguna()
    {
        return view('Pages.Adminsite.DashboardTambahPengguna');
    }

    public function viewEditPengguna($id)
    {
        $user = User::find($id);

        return view('Pages.Adminsite.DashboardEditPengguna', compact('user'));
    }

    public function viewKategori()
    {
        $kategori = Kategori::all();

        return view('Pages.Adminsite.DashboardKategori', compact('kategori'));
    }

    public function viewTambahKategori()
    {
        return view('Pages.Adminsite.DashboardTambahKategori');
    }

    public function viewEditKategori($id)
    {
        $kategori = Kategori::find($id);

        return view('Pages.Adminsite.DashboardEditKategori', compact('kategori'));
    }
}
