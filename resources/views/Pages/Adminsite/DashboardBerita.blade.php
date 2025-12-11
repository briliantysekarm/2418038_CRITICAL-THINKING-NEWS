@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Daftar Berita</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>

        <div class="action-buttons" style="display: flex; gap: 10px;">
            <a href="{{ route('export-news-pdf') }}" class="btn" style="background-color: #dc3545;">
                <i class="fa-solid fa-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('add-news') }}" class="btn">Tambah Berita</a>
        </div>
    </div>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Berita</th>
                    <th>Kategori</th>
                    <th>Tanggal Publikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($berita->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data berita</td>
                    </tr>
                @endif
                @foreach ($berita as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->kategori->nama ?? '-' }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('edit-news', $item->id) }}">
                                <button class="edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </button>
                            </a>
                            <form action="{{ route('delete-data-news', $item->id) }}" method="POST" style="width: 10px">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
