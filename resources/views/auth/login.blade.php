<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK UKT Pasir Kujang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap 5 & Bootstrap Icons CDN Fallback --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .logo-container {
            width: 110px;
            height: 110px;
            margin: 0 auto;
            background: #ffffff;
            padding: 8px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .btn-custom-primary {
            background-color: #ea580c;
            border-color: #ea580c;
            color: #ffffff;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-custom-primary:hover {
            background-color: #c2410c;
            border-color: #c2410c;
            color: #ffffff;
        }

        .form-control {
            padding: 10px 14px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 0.25rem rgba(249, 115, 22, 0.25);
        }

        .input-group-text {
            border-radius: 8px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">

            <div class="card login-card p-3 p-sm-4">
                <div class="card-body">

                    {{-- Header Logo & Judul --}}
                    <div class="text-center mb-4">
                        <div class="logo-container mb-3">
                            {{-- Sesuaikan path gambar logo kamu di folder public/images/ --}}
                            <img src="{{ asset('images/pasirkujang.png') }}" alt="Logo Pasir Kujang" class="logo-img">
                        </div>
                        <h5 class="fw-bold text-dark mb-1">SPK UKT PASIR KUJANG</h5>
                        <p class="text-muted small mb-0">Sistem Pendukung Keputusan Ujian Kenaikan Tingkat</p>
                    </div>

                    {{-- Pesan Error --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 py-2 px-3 small mb-3" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill fs-6 me-2"></i>
                                <div>{{ $errors->first() }}</div>
                            </div>
                            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Form Login --}}
                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email" class="form-control border-start-0 bg-light"
                                    placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="password" class="form-control border-start-0 bg-light"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check mb-0">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-custom-primary w-100 d-flex align-items-center justify-content-center gap-2">
                            <span>Masuk ke Sistem</span>
                            <i class="bi bi-arrow-right-short fs-5"></i>
                        </button>
                    </form>

                </div>
            </div>

            {{-- Footer Text --}}
            <div class="text-center mt-4">
                <small class="text-muted" style="font-size: 12px;">
                    &copy; {{ date('Y') }} Perguruan Pencak Silat Pasir Kujang Pusat.
                </small>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>