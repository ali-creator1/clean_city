<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CleanCity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-card {
            background: #fff; border-radius: 20px; overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15); max-width: 900px; width: 100%;
        }
        .auth-left {
            background: linear-gradient(135deg, #0f5132, #198754);
            display: flex; flex-direction: column; justify-content: center;
            padding: 50px; color: white;
        }
        .auth-left h2 { font-weight: 800; font-size: 2rem; }
        .auth-right { padding: 50px; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 2px solid #e9ecef; }
        .form-control:focus { border-color: #198754; box-shadow: 0 0 0 0.2rem rgba(25,135,84,0.15); }
        .btn-auth {
            border-radius: 12px; padding: 12px; font-weight: 600;
            font-size: 1.05rem; transition: all 0.3s;
        }
        .btn-auth:hover { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(25,135,84,0.3); }
        .input-icon { position: relative; }
        .input-icon i {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #adb5bd; font-size: 1.1rem;
        }
        .input-icon input { padding-left: 42px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-card mx-auto">
            <div class="row g-0">
                <div class="col-lg-5 auth-left d-none d-lg-flex">
                    <div>
                        <i class="bi bi-recycle fs-1 mb-3 d-block"></i>
                        <h2>Bon retour !</h2>
                        <p class="opacity-75 mt-3">Connectez-vous pour accéder à votre espace CleanCity et gérer les signalements de propreté urbaine.</p>
                        <div class="mt-4 pt-3 border-top border-white border-opacity-25">
                            <small class="opacity-50">Pas encore de compte ?</small><br>
                            <a href="{{ route('register') }}" class="text-white fw-bold text-decoration-none">Créer un compte →</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 auth-right">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-success"><i class="bi bi-recycle me-2"></i>CleanCity</h3>
                        <p class="text-muted">Connexion à votre compte</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3">
                            @foreach($errors->all() as $error)
                                <p class="mb-0"><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-icon">
                                <i class="bi bi-envelope"></i>
                                <input type="email" name="email" class="form-control" placeholder="votre@email.com" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Mot de passe</label>
                            <div class="input-icon">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-auth w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                        </button>
                        <div class="text-center d-lg-none">
                            <a href="{{ route('register') }}" class="text-success text-decoration-none fw-semibold">Créer un compte</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
