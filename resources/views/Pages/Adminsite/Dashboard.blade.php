@extends('Layouts.main-layouts')
@section('content')
    <main class="dashboard">
        <h2>Welcome to Critical Thinking News Dashboard</h2>
        <p>Kelola berita, opini, dan fakta terkini di sini.</p>

        <div class="cards" style="margin-bottom: 20px;">
            @if (Auth::user()->role == 'admin')
                <div class="card">
                    <h3>Total Berita</h3>
                    <h1>{{ $beritaCount }}</h1>
                </div>
            @endif
            @if (Auth::user()->role == 'admin')
                <div class="card">
                    <h3>Total Pengguna</h3>
                    <h1>{{ $userCount }}</h1>
                </div>
            @endif
            @if (Auth::user()->role == 'admin')
                <div class="card">
                    <h3>Total Kategori</h3>
                    <h1>{{ $kategoriCount }}</h1>
                </div>
            @endif
        </div>

        <div class="cards">
            @if (Auth::user()->role == 'admin')
                <div class="card">
                    <h3>Daftar Kategori</h3>
                    <p>Lihat semua kategori yang telah kamu tambahkan.</p>
                    <a href="{{ route('category-dashboard') }}" class="btn">Lihat Kategori</a>
                </div>
            @endif
            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                <div class="card">
                    <h3>Daftar Berita</h3>
                    <p>Lihat semua berita yang telah kamu tambahkan.</p>
                    <a href="{{ route('news-dashboard') }}" class="btn">Lihat Berita</a>
                </div>
            @endif

            @if (Auth::user()->role == 'admin')
                <div class="card">
                    <h3>Daftar Pengguna</h3>
                    <p>Lihat semua pengguna yang telah menggunakan aplikasi ini.</p>
                    <a href="{{ route('user-dashboard') }}" class="btn">Lihat Pengguna</a>
                </div>
            @endif
        </div>
    </main>
@endsection
