<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Akun') - Adit Chocolate</title>
    <link rel="stylesheet" href="{{ asset('guest/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/css/responsive.css') }}">
    <style>
        body.auth-page {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(42, 18, 12, .92), rgba(103, 53, 31, .82)),
                url("{{ asset('guest/css/images/slider-img.png') }}") center / cover fixed;
        }

        .auth-shell {
            max-width: 580px;
        }

        .auth-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .24);
        }

        .auth-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
        }

        .auth-title {
            color: #5a2c1b;
        }

        .auth-submit {
            background: #5a2c1b;
            border-color: #5a2c1b;
            color: #fff;
        }

        .auth-submit:hover,
        .auth-submit:focus {
            background: #7a4228;
            border-color: #7a4228;
            color: #fff;
        }
    </style>
</head>
<body class="auth-page">
    <main class="container auth-shell py-5">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" aria-label="Kembali ke Adit Chocolate">
                <img class="auth-logo" src="{{ asset('guest/css/images/Chocolate%20Cute%20Beverage%20Store%20Logo.png') }}"
                     alt="Logo Adit Chocolate">
            </a>
            <h1 class="h3 text-white mt-3 mb-0">Adit Chocolate</h1>
        </div>

        <section class="card auth-card">
            <div class="card-body p-4 p-md-5">
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>

        <p class="text-center text-white mt-4 mb-0">Adit Chocolate</p>
    </main>
</body>
</html>
