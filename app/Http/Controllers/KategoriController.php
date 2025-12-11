<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    public function create(Request $request){
        $validated = Validator::make($request->all(), [
            'nama' => 'required',
        ]);
        if($validated->fails()){
            return redirect()->route('add-category')->with([
                'error' => 'Kategori gagal ditambahkan',
                'errors' => $validated->errors()
            ]);
        }
        $kategori = Kategori::create($validated->validated());

        return redirect()->route('category-dashboard')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id){
        $validated = Validator::make($request->all(), [
            'nama' => 'required',
        ]);
        if($validated->fails()){
            return redirect()->route('add-category')->with([
                'error' => 'Kategori gagal ditambahkan',
                'errors' => $validated->errors()
            ]);
        }
        $kategori = Kategori::find($id);
        $kategori->update($validated->validated());

        return redirect()->route('category-dashboard')->with('success', 'Kategori berhasil diubah');
    }

    public function delete($id){
        $kategori = Kategori::find($id);
        $kategori->delete();

        return redirect()->route('category-dashboard')->with('success', 'Kategori berhasil dihapus');
    }

    public function exportPdf(){
        $kategori = Kategori::all();

    $pdf = Pdf::loadView('pdf.export-kategori', ['kategori' => $kategori]);
        return $pdf->download('kategori.pdf');
    }
}
