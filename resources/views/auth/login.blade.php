<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UniversalPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        }
        .login-card {
            width: 100%; max-width: 420px;
            background: #fff; border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            padding: 2.5rem; margin: 1rem;
        }
        .login-brand {
            font-size: 1.5rem; font-weight: 800;
            text-align: center; margin-bottom: 0.25rem;
        }
        .login-brand span { color: #6366f1; }
        .login-subtitle { text-align: center; color: #64748b; font-size: .875rem; margin-bottom: 2rem; }
        .form-label { font-weight: 500; font-size: .875rem; }
        .form-control { border-radius: 10px; padding: .65rem .9rem; border: 1px solid #e2e8f0; }
        .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 .2rem rgba(99,102,241,.2); }
        .btn-login {
            background: #6366f1; border: none; border-radius: 10px;
            padding: .7rem; font-weight: 600; font-size: .95rem;
            transition: all .2s;
        }
        .btn-login:hover { background: #4f46e5; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,.35); }
        .input-group-text { background: #f8fafc; border-radius: 10px 0 0 10px; border: 1px solid #e2e8f0; border-right: 0; color: #6366f1; }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .footer-text { text-align: center; margin-top: 1.5rem; font-size: .75rem; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <i class="bi bi-shop me-2" style="color:#6366f1;"></i>Universal<span>POS</span>
        </div>
        <div class="login-subtitle">Masuk ke panel administrasi toko</div>

        @if($errors->any())
            <div class="alert alert-danger py-2" style="font-size:.85rem;border-radius:10px;">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" id="username" class="form-control"
                           value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-login text-white w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="footer-text">
            &copy; {{ date('Y') }} UniversalPOS — Sistem Kasir Modern
        </div>
    </div>
</body>
</html>
