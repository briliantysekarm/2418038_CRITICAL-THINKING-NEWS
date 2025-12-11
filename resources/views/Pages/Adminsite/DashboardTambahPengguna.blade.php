@extends('Layouts.main-layouts')

@section('content')
    <h1 class='dashboard-header'>Tambah User</h1>
    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
    </div>
    <div class="form-container">
        <form action="{{ route('add-data-user') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama">
                    @if ($errors->has('nama'))
                        <div class="error-nama error">{{ $errors->first('nama') }}</div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" placeholder="Masukkan email">
                    @if ($errors->has('email'))
                        <div class="error-email error">{{ $errors->first('email') }}</div>
                    @endif
                </div>
            </div>
            <div class="form-row">

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Masukkan password">
                        <button type="button" class="toggle-password" onclick="togglePassword(this)"
                            aria-label="Toggle password visibility">
                            <span class="password-icon">
                                <i class="fa-solid fa-eye-slash"></i>
                            </span>
                        </button>
                    </div>
                    @if ($errors->has('password'))
                        <div class="error-password error">{{ $errors->first('password') }}</div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="no_hp">Nomor Telepon</label>
                    <input type="number" id="no_hp" name="no_hp">
                    @if ($errors->has('no_hp'))
                        <div class="error-no_hp error">{{ $errors->first('no_hp') }}</div>
                    @endif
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

        let nama = document.getElementById('nama');
        let errorNama = document.querySelector('.error-nama');
        let email = document.getElementById('email');
        let errorEmail = document.querySelector('.error-email');
        let password = document.getElementById('password');
        let errorPassword = document.querySelector('.error-password');
        let no_hp = document.getElementById('no_hp');
        let errorNoHp = document.querySelector('.error-no_hp');

        nama.addEventListener('input', function() {
            errorNama.textContent = '';
        });
        email.addEventListener('input', function() {
            errorEmail.textContent = '';
        });
        password.addEventListener('input', function() {
            errorPassword.textContent = '';
        });
        no_hp.addEventListener('input', function() {
            errorNoHp.textContent = '';
        });
    </script>
@endsection
