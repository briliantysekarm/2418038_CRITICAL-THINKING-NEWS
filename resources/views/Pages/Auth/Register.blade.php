@extends('Layouts.main-auth-layouts')


@section('content')
    <div class="container">
        <div class="left">
            <img src="./images/slogan.png" alt="Illustration" class="left-img" />
        </div>
        <div class="right">
            <h1 class="brand">
                CRITICAL <span class="red">THINKING</span>
                <span class="rotate">news</span>
            </h1>
            <h2 class="welcome">Welcome!</h2>
            <p class="subtitle">Create free account or log in to get started</p>

            <form class="login-form" action="{{ route('auth-register') }}" method="post">
                @csrf
                <label>Name</label>
                <input type="text" name="nama" placeholder="Enter your name" />
                @if ($errors->has('nama'))
                    <div class="error-nama error">{{ $errors->first('nama') }}</div>
                @endif
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" />
                @if ($errors->has('email'))
                    <div class="error-email error">{{ $errors->first('email') }}</div>
                @endif
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" />
                @if ($errors->has('password'))
                    <div class="error-password error">{{ $errors->first('password') }}</div>
                @endif
                <label for="no_hp">Nomor Telepon</label>
                <input type="number" id="no_hp" name="no_hp" placeholder="Enter your phone number" />
                @if ($errors->has('no_hp'))
                    <div class="error-no_hp error">{{ $errors->first('no_hp') }}</div>
                @endif

                <button type="submit" class="btn-register">Register</button>
                <button type="button" class="btn-register" onclick="location.href='{{ route('login') }}'">Login</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        let email = document.querySelector('input[name="email"]');
        let password = document.querySelector('input[name="password"]');
        let errorEmail = document.querySelector('.error-email');
        let errorPassword = document.querySelector('.error-password');
        let no_hp = document.querySelector('input[name="no_hp"]');
        let errorNoHp = document.querySelector('.error-no_hp');
        let nama = document.querySelector('input[name="nama"]');
        let errorNama = document.querySelector('.error-nama');

        email.addEventListener('input', function() {
            errorEmail.textContent = '';
            errorEmail.style.display = 'none';
        });

        password.addEventListener('input', function() {
            errorPassword.textContent = '';
            errorPassword.style.display = 'none';
        });

        no_hp.addEventListener('input', function() {
            errorNoHp.textContent = '';
            errorNoHp.style.display = 'none';
        });

        nama.addEventListener('input', function() {
            errorNama.textContent = '';
            errorNama.style.display = 'none';
        });
    </script>
@endsection
