<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css?family=Inria+Serif&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Instrument+Serif&display=swap" rel="stylesheet" />
    <link href="css/login.css" rel="stylesheet" />
    <title>Login - Critical Thinking News</title>

    <style>
        /* Tambahan kecil untuk style admin link */
        .admin-link {
            margin-top: 10px;
            font-size: 0.95rem;
            text-align: center;
        }

        .admin-link a {
            color: #b54242;
            text-decoration: none;
            font-weight: bold;
        }

        .admin-link a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<div id="toast" class="toast"></div>

<body>

    @yield('content')
    @yield('script')
    <script>
        let toast = document.getElementById('toast');
        @if (session('success'))
            toast.textContent = "{{ session('success') }}";
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        @endif
    </script>
</body>

</html>
