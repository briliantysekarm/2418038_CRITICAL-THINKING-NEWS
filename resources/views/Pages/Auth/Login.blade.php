@extends('Layouts.main-auth-layouts')

@section('content')
    <div class="container">

        <!-- LEFT SIDE -->
        <div class="left">
            <img src="./images/slogan.png" alt="Illustration" class="left-img" />
        </div>

        <!-- RIGHT SIDE -->
        <div class="right">
            <h1 class="brand">
                CRITICAL <span class="red">THINKING</span> <span class="rotate">news</span>
            </h1>

            <h2 class="welcome">Welcome!</h2>
            <p class="subtitle">Create free account or log in to get started</p>

            <form class="login-form" action="{{ route('auth-login') }}" method="POST">
                @csrf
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

                <button type="submit" class="btn-login">Login</button>
                <button type="button" class="btn-register"
                    onclick="location.href='{{ route('register') }}'">Register</button>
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

        email.addEventListener('input', function() {
            errorEmail.textContent = '';
            errorEmail.style.display = 'none';
        });

        password.addEventListener('input', function() {
            errorPassword.textContent = '';
            errorPassword.style.display = 'none';
        });
    </script>
@endsection
