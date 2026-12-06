<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') - {{ config('app.name', 'CRM System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Inter',sans-serif;margin:0;}
        .auth-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0b1f3a 0%,#163d6b 50%,#0d6efd 100%);padding:2rem;}
        .auth-card{width:100%;max-width:460px;background:#fff;border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,.2);overflow:hidden;}
        .auth-header{padding:2rem 2rem .5rem;text-align:center;}
        .auth-body{padding:0 2rem 2rem;}
        .auth-brand{width:58px;height:58px;border-radius:16px;background:linear-gradient(135deg,#3b82f6,#0d6efd);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem;margin:0 auto 1rem;}
        .form-control{border-radius:10px;padding:.75rem 1rem;border-color:#d8e1ee;}
        .form-control:focus{border-color:#86b7fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.08);}
        .btn-primary{background:#0d6efd;border-color:#0d6efd;border-radius:10px;padding:.75rem 1rem;font-weight:600;}
        .btn-primary:hover{background:#0a58ca;border-color:#0a58ca;}
        .form-label{font-weight:600;font-size:.85rem;color:#334155;}
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-brand"><i class="bi bi-grid-1x2-fill"></i></div>
            <h4 class="fw-bold mb-1" style="color:#102a4c;">CRM System</h4>
            <p class="text-muted small mb-0">@yield('subtitle', 'Sign in to your account')</p>
        </div>
        <div class="auth-body">
            @if(session('status'))
                <div class="alert alert-success py-2">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>