<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - 7°Celcius Cafe</title>
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-bg: #1a252c;
            --accent-color: #ff6f59;
            --font-main: 'Outfit', sans-serif;
        }

        body {
            font-family: var(--font-main);
            background: linear-gradient(135deg, #0f171e, var(--primary-bg));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 16px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: all 0.3s;
        }

        .login-header {
            background-color: var(--primary-bg);
            color: white;
            padding: 30px 24px;
            text-align: center;
            border-bottom: 4px solid var(--accent-color);
        }

        .btn-primary-custom {
            background-color: var(--primary-bg);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background-color: #2c3e4a;
            color: white;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 111, 89, 0.15);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('images/logo.svg') }}" class="rounded-circle bg-white mb-2 shadow" alt="7°C Logo" style="width: 60px; height: 60px; padding: 2px;">
            <h4 class="fw-bold m-0">7°Celcius Cafe</h4>
            <small class="text-white-50 mt-1 d-block">Dashboard Portal Karyawan</small>
        </div>
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success py-2 mb-3" style="border-radius: 8px; font-size: 0.85rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger py-2 mb-3" style="border-radius: 8px; font-size: 0.85rem;">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Karyawan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-regular fa-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control border-start-0 bg-light" placeholder="nama@7celcius.com" value="{{ old('email') }}" required autofocus style="font-size: 0.9rem;">
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 bg-light" placeholder="Masukkan password" required style="font-size: 0.9rem;">
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary-custom"><i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Aplikasi</button>
                </div>
            </form>
            
            <div class="text-center mt-4">
                <a href="{{ route('customer.menu') }}" class="text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Ke Menu Customer (Ordering)</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
