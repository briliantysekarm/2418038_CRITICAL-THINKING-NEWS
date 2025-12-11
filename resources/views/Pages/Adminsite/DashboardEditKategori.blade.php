@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Ubah Kategori</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
    </div>
    <div class="form-container">
        <form action="{{ route('update-data-category', $kategori->id) }}" method="POST">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama" value="{{ $kategori->nama }}">
                @if($errors->has('nama'))
                    <div class="error">{{ $errors->first('nama') }}</div>
                @endif
            </div>
            <div class="btn-group"> 
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form> 
    </div>
@endsection
@section('script')
    <script>
        let nama = document.getElementById('nama');
        let errorNama = document.querySelector('.error');
        nama.addEventListener('input', function() {
            errorNama.textContent = '';
        });
    </script>
@endsection
