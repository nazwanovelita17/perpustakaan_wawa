<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --peach: #ffb7a5;
            --peach-soft: #ffe5dd;

            --blue: #a8d8ff;
            --green: #b8f2e6;

            --gray: #f1f3f5;
            --text: #555;

            --gradient-main: linear-gradient(135deg, #ffb7a5, #a8d8ff, #b8f2e6);
            --gradient-soft: linear-gradient(135deg, #ffe5dd, #eaf6ff);

            --shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        body {
            background: var(--gradient-soft);
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            color: var(--text);
        }

        .login-container {
            width: 350px;
        }

        .form-control {
            border-radius: 50px;
            border: none;
            padding: 12px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .btn-custom {
            background: linear-gradient(135deg, #ffb7a5, #a8d8ff);
            border: none;
            color: #333;
            border-radius: 50px;
            padding: 10px;
            font-weight: 600;
        }

        .btn-custom:hover {
            opacity: 0.9;
        }

        .btn-secondary-custom {
            background: #b8f2e6;
            border: none;
            color: #333;
            border-radius: 50px;
        }
    </style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="login-container">

        <div class="text-center mb-4">
            <i class="bi bi-book" style="font-size: 55px; color: #ffb7a5;"></i>
            <h3 class="mt-2">Perpustakaan</h3>
            <p class="text-muted">Silakan masuk ke sistem</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <input type="email" name="email" class="form-control"
                       placeholder="Email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control"
                       placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-custom w-100 mb-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>

            <a href="/daftar" class="btn btn-secondary-custom w-100">
                Daftar Akun Baru
            </a>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>