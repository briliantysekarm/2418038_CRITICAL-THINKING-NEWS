<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PenggunaController extends Controller
{
    public function create(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'nama' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'password' => 'required',
        ]);

        if($validated->fails()){
            return redirect()->route('add-user')->with([
                'error' => 'Pengguna gagal ditambahkan',
                'errors' => $validated->errors()
            ]);
        }

        $user = User::create([
            'nama' => $validated->validated()['nama'],
            'email' => $validated->validated()['email'],
            'no_hp' => $validated->validated()['no_hp'],
            'password' => Hash::make($validated->validated()['password']),
        ]);

        return redirect()->route('user-dashboard')->with([
            'success' => 'Pengguna berhasil ditambahkan',
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'nama' => 'required',
            'email' => 'required|email',    
            'no_hp' => 'required'
        ]);

        if($validated->fails()){
            return redirect()->route('edit-user', $id)->with([
                'error' => 'Pengguna gagal ditambahkan',
                'errors' => $validated->errors()
            ]);
        }

        $user = User::find($id);
        $user->update([
            'nama' => $validated->validated()['nama'],
            'email' => $validated->validated()['email'],
            'no_hp' => $validated->validated()['no_hp']
        ]);

        return redirect()->route('user-dashboard')->with([
            'success' => 'Pengguna berhasil diubah',
        ]);
    }

    public function delete($id)
    {
        $user = User::find($id);
        $user->delete();

        return redirect()->route('user-dashboard')->with([
            'success' => 'Pengguna berhasil dihapus',
        ]);
    }
}
