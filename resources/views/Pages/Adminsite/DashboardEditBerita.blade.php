@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Tambah Berita</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
    </div>
    <div class="form-container">
        <form action="{{ route('update-data-news', $berita->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" placeholder="Masukkan judul"
                    value="{{ $berita->judul }}">
                @if ($errors->has('judul'))
                    <div class="error-judul error">{{ $errors->first('judul') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="gambar">Upload Gambar</label>
                <div class="file-input-wrapper">
                    <input type="file" id="gambar" name="gambar" accept="image/*" onchange="displayFileName(this)">
                    <label for="gambar" class="file-input-label">
                        <i class="fas fa-upload"></i>
                        <span>Pilih gambar atau drag & drop</span>
                    </label>
                </div>
                <p class="file-name" id="fileNameDisplay">Belum ada file yang dipilih</p>
                @if ($errors->has('gambar'))
                    <div class="error-gambar error">{{ $errors->first('gambar') }}</div>
                @endif
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id">
                        <option value="{{ $berita->kategori_id }}">{{ $berita->kategori->nama }}</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('kategori_id'))
                        <div class="error-kategori_id error">{{ $errors->first('kategori_id') }}</div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Tulis deskripsi artikel di sini...">{{ $berita->deskripsi }}</textarea>
                    @if ($errors->has('deskripsi'))
                        <div class="error-deskripsi error">{{ $errors->first('deskripsi') }}</div>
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
        function displayFileName(input) {
            const fileNameDisplay = document.getElementById('fileNameDisplay');

            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                fileNameDisplay.textContent = fileName;
                fileNameDisplay.style.color = '#28a745';
                fileNameDisplay.style.fontWeight = '500';
            } else {
                fileNameDisplay.textContent = 'Belum ada file yang dipilih';
                fileNameDisplay.style.color = '#6c757d';
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const fields = [{
                    input: 'judul',
                    error: '.error-judul'
                },
                {
                    input: 'gambar',
                    error: '.error-gambar'
                },
                {
                    input: 'kategori_id',
                    error: '.error-kategori_id'
                },
                {
                    input: 'deskripsi',
                    error: '.error-deskripsi'
                }
            ];

            fields.forEach(function(field) {
                const inputEl = document.getElementById(field.input);
                const errorEl = document.querySelector(field.error);

                if (inputEl && errorEl) {
                    const eventType = (inputEl.tagName === 'SELECT' || inputEl.type === 'file') ? 'change' :
                        'input';

                    inputEl.addEventListener(eventType, function() {
                        errorEl.textContent = '';
                        errorEl.style.display = 'none';
                    });
                }
            });
        });
    </script>
@endsection
