@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Daftar Kategori</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>

        <div class="action-buttons" style="display: flex; gap: 10px;">
            <a href="{{ route('export-category-pdf') }}" class="btn" style="background-color: #dc3545;">
                <i class="fa-solid fa-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('add-category') }}" class="btn">Tambah Kategori</a>
        </div>
    </div>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($kategori->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada kategori</td>
                    </tr>
                @endif
                @foreach ($kategori as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td class="actions">
                            <a href="{{ route('edit-category', $item->id) }}">
                                <button class="edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </button>
                            </a>
                            <form action="{{ route('delete-data-category', $item->id) }}" method="POST"
                                style="width: 10px">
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
