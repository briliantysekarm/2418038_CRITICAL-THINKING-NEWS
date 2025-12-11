@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Daftar Pengguna</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
        <a href="{{ route('add-user') }}" class="btn">Tambah User</a>
    </div>

    <div class="container">
        <table>
            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @if ($user->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data pengguna</td>
                    </tr>
                @endif
                @foreach ($user as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('edit-user', $item->id) }}">
                                <button class="edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </button>
                            </a>
                            <form action="{{ route('delete-data-user', $item->id) }}" method="POST"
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
