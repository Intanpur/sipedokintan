<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi 2FA - SIPEDOK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f0fdfa; min-height: 100vh; display: flex; align-items: center; }
        .card-2fa { max-width: 420px; border: 0; border-radius: 16px; }
        .btn-teal { background: #0d9488; color: #fff; border: 0; }
        .btn-teal:hover { background: #0f766e; color: #fff; }
        .icon-box { width: 56px; height: 56px; border-radius: 14px; background: #ccfbf1; color: #0f766e; font-size: 1.6rem; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card card-2fa shadow-sm mx-auto p-4">

        <div class="text-center mb-3">
            <div class="icon-box d-inline-flex align-items-center justify-content-center mb-2">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h5 class="fw-bold mb-1">Verifikasi Dua Langkah</h5>
            <p class="text-muted small mb-0" id="hint-code">
                Masukkan kode 6 digit dari aplikasi autentikator Anda.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('two-factor.login.store') }}" id="form-2fa">
            @csrf

            <div class="mb-3" id="field-code">
                <label for="code" class="form-label small fw-semibold">Kode autentikator</label>
                <input type="text" id="code" name="code" class="form-control text-center fs-5"
                       inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus>
            </div>

            <div class="mb-3 d-none" id="field-recovery">
                <label for="recovery_code" class="form-label small fw-semibold">Kode pemulihan</label>
                <input type="text" id="recovery_code" name="recovery_code" class="form-control"
                       autocomplete="off" disabled>
            </div>

            <button type="submit" class="btn btn-teal w-100 mb-3">
                <i class="bi bi-check2-circle me-1"></i> Verifikasi
            </button>
        </form>

        <div class="text-center">
            <button type="button" class="btn btn-link btn-sm text-decoration-none" id="toggle-recovery">
                Gunakan kode pemulihan
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        var toggle = document.getElementById('toggle-recovery');
        var codeField = document.getElementById('field-code');
        var recoveryField = document.getElementById('field-recovery');
        var codeInput = document.getElementById('code');
        var recoveryInput = document.getElementById('recovery_code');
        var hint = document.getElementById('hint-code');
        var usingRecovery = false;

        toggle.addEventListener('click', function () {
            usingRecovery = !usingRecovery;
            codeField.classList.toggle('d-none', usingRecovery);
            recoveryField.classList.toggle('d-none', !usingRecovery);
            codeInput.disabled = usingRecovery;
            recoveryInput.disabled = !usingRecovery;
            hint.textContent = usingRecovery
                ? 'Masukkan salah satu kode pemulihan yang Anda simpan. Setiap kode hanya bisa dipakai sekali.'
                : 'Masukkan kode 6 digit dari aplikasi autentikator Anda.';
            toggle.textContent = usingRecovery ? 'Kembali ke kode autentikator' : 'Gunakan kode pemulihan';
            (usingRecovery ? recoveryInput : codeInput).focus();
        });
    })();
</script>
</body>
</html>
