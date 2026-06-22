<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PELAEZ MOTORS S.A.C.</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-dark">
<main class="min-vh-100 d-flex align-items-center justify-content-center p-4">
    <section class="card shadow-lg border-0" style="max-width: 430px; width: 100%;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="brand-mark rounded"><i class="bi bi-tools fs-4"></i></div>
                <div>
                    <h1 class="h4 mb-0">PELAEZ MOTORS</h1>
                    <small class="text-muted">Ingreso al sistema</small>
                </div>
            </div>
            <form method="POST" action="{{ route('login.authenticate') }}" class="vstack gap-3">
                @csrf
                <div>
                    <label class="form-label">Usuario, DNI o correo</label>
                    <input name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" required autofocus>
                    @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label">Contrasena</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <label class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input">
                    <span class="form-check-label">Recordar sesion</span>
                </label>
                <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Ingresar</button>
                <a href="#" class="small text-center">Solicitar restablecimiento de contrasena</a>
            </form>
        </div>
    </section>
</main>
</body>
</html>
