<nav class="navbar">
    <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </div>

    <div class="menu">
        <a href="#home">Home</a>
        <a href="#opinion">Opinion</a>
        <a href="#fact">Fact</a>
        <a href="#privacy">Privacy</a>
        <a href="#contact">Contact</a>
        @if(Auth::user())
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('auth-logout') }}">Logout</a>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endif
    </div>

    <!-- 3 DOTS -->
    <div class="menu-dots" onclick="toggleDropdown()">⋮</div>

    <div class="dropdown" id="dropdown">
        <a href="#home">Home</a>
        <a href="#opinion">Opinion</a>
        <a href="#fact">Fact</a>
        <a href="#privacy">Privacy</a>
        <a href="#contact">Contact</a>
    </div>
</nav>
