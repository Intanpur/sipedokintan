<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password - SIPEDOK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f0fdfa; min-height: 100vh; display: flex; align-items: center; }
        .card-confirm { max-width: 420px; border: 0; border-radius: 16px; }
        .btn-teal { background: #0d9488; color: #fff; border: 0; }
        .btn-teal:hover { background: #0f766e; color: #fff; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card card-confirm shadow-sm mx-auto p-4">

        <div class="text-center mb-3">
            <i class="bi bi-lock-fill fs-2 text-teal" style="color:#0d9488"></i>
            <h5 class="fw-bold mt-2 mb-1">Konfirmasi Password</h5>
            <p class="text-muted small mb-0">
                Demi keamanan, masukkan password Anda untuk mengubah pengaturan 2FA.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.confirm.store') }}">
            @csrf

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       autocomplete="current-password" required autofocus>
            </div>

            <button type="submit" class="btn btn-teal w-100">
                <i class="bi bi-check2-circle me-1"></i> Konfirmasi
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('profile.show') }}" class="small text-decoration-none">Kembali ke profil</a>
        </div>
    </div>
</div>
</body>
</html>
