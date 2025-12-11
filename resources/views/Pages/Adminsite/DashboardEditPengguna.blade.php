@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Edit User</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
    </div>
    <div class="form-container">
        <form action="{{ route('update-data-user', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama" value="{{ $user->nama }}">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" placeholder="Masukkan email" value="{{ $user->email }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="no_hp">Nomor Telepon</label>
                    <input type="number" id="no_hp" name="no_hp" value="{{ $user->no_hp }}">
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
@endsection
@section('script')
    <script>
        function togglePassword(button) {
            const wrapper = button.closest('.password-wrapper');
            const input = wrapper.querySelector('input');
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
@endsection
