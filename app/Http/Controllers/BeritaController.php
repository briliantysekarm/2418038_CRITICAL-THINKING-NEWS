<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BeritaController extends Controller
{
    public function create(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'judul' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori_id' => 'required',
            'deskripsi' => 'required',
        ]);

        if ($validated->fails()) {
            return redirect()->route('add-news')->with([
                'error' => 'Berita gagal ditambahkan',
                'errors' => $validated->errors(),
            ]);
        }

        $gambar = $request->file('gambar');
        $namaGambar = time().'.png';
        $gambar->move(public_path('images'), $namaGambar);

        $berita = Berita::create([
            'user_id' => Auth::user()->id,
            'judul' => $request->judul,
            'gambar' => $namaGambar,
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('news-dashboard')->with('success', 'Berita berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            
            'judul' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori_id' => 'required',
            'deskripsi' => 'required',
        ]);

        if ($validated->fails()) {
            return redirect()->route('edit-news', $id)->with([
                'error' => 'Berita gagal ditambahkan',
                'errors' => $validated->errors(),
            ]);
        }

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaGambar = time().'.png';
            $gambar->move(public_path('images'), $namaGambar);
        }

        $berita = Berita::find($id);
        $berita->update([
            'user_id' => Auth::user()->id,
            'judul' => $request->judul,
            'gambar' => $request->hasFile('gambar') ? $namaGambar : $berita->gambar,
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('news-dashboard')->with('success', 'Berita berhasil diubah');
    }

    public function delete($id)
    {
        $berita = Berita::find($id);
        $berita->delete();

        return redirect()->route('news-dashboard')->with('success', 'Berita berhasil dihapus');
    }
    public function exportPdf()
{
    $berita = Berita::with('kategori')->get();

    $pdf = Pdf::loadView('pdf.export-berita', ['berita' => $berita]);

    return $pdf->download('laporan-berita.pdf');
}
}
