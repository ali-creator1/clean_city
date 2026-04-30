<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - CleanCity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif; padding: 20px 0;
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
        .form-control, .form-select { border-radius: 12px; padding: 12px 16px; border: 2px solid #e9ecef; }
        .form-control:focus, .form-select:focus { border-color: #198754; box-shadow: 0 0 0 0.2rem rgba(25,135,84,0.15); }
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
        .input-icon input, .input-icon select { padding-left: 42px; }
        .role-option { cursor: pointer; transition: all 0.2s; border: 2px solid #e9ecef; border-radius: 12px; padding: 12px; text-align: center; }
        .role-option:hover { border-color: #198754; background: #d1e7dd; }
        .role-option.active { border-color: #198754; background: #d1e7dd; }
        .role-option input[type="radio"] { display: none; }
        .role-option input[type="radio"]:checked + .role-content { color: #0f5132; }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-card mx-auto">
            <div class="row g-0">
                <div class="col-lg-5 auth-left d-none d-lg-flex">
                    <div>
                        <i class="bi bi-recycle fs-1 mb-3 d-block"></i>
                        <h2>Rejoignez CleanCity</h2>
                        <p class="opacity-75 mt-3">Créez votre compte et participez à rendre votre ville plus propre. Choisissez votre rôle et commencez dès maintenant.</p>
                        <div class="mt-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-person-circle fs-4 me-3 opacity-75"></i>
                                <div><strong>Personne</strong><br><small class="opacity-75">Signalez les problèmes</small></div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-building fs-4 me-3 opacity-75"></i>
                                <div><strong>Baladiya</strong><br><small class="opacity-75">Gérez les signalements</small></div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-truck fs-4 me-3 opacity-75"></i>
                                <div><strong>Company</strong><br><small class="opacity-75">Intervenez sur le terrain</small></div>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-top border-white border-opacity-25">
                            <small class="opacity-50">Déjà un compte ?</small><br>
                            <a href="{{ route('login') }}" class="text-white fw-bold text-decoration-none">Se connecter →</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 auth-right">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-success"><i class="bi bi-recycle me-2"></i>CleanCity</h3>
                        <p class="text-muted">Créer un nouveau compte</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3">
                            @foreach($errors->all() as $error)
                                <p class="mb-0"><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nom complet</label>
                            <div class="input-icon">
                                <i class="bi bi-person"></i>
                                <input type="text" name="name" class="form-control" placeholder="Votre nom" value="{{ old('name') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-icon">
                                <i class="bi bi-envelope"></i>
                                <input type="email" name="email" class="form-control" placeholder="votre@email.com" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Mot de passe</label>
                                <div class="input-icon">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" class="form-control" placeholder="••••••" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Confirmer</label>
                                <div class="input-icon">
                                    <i class="bi bi-lock-fill"></i>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Choisir votre rôle</label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <label class="role-option d-block" id="role-personne">
                                        <input type="radio" name="role" value="personne" {{ old('role') == 'personne' ? 'checked' : '' }} required>
                                        <div class="role-content">
                                            <i class="bi bi-person-circle fs-4 text-success d-block mb-1"></i>
                                            <small class="fw-semibold">Personne</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <label class="role-option d-block" id="role-baladiya">
                                        <input type="radio" name="role" value="baladiya" {{ old('role') == 'baladiya' ? 'checked' : '' }}>
                                        <div class="role-content">
                                            <i class="bi bi-building fs-4 text-primary d-block mb-1"></i>
                                            <small class="fw-semibold">Baladiya</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <label class="role-option d-block" id="role-company">
                                        <input type="radio" name="role" value="company" {{ old('role') == 'company' ? 'checked' : '' }}>
                                        <div class="role-content">
                                            <i class="bi bi-truck fs-4 text-warning d-block mb-1"></i>
                                            <small class="fw-semibold">Company</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-auth w-100 mb-3">
                            <i class="bi bi-person-plus me-2"></i>S'inscrire
                        </button>
                        <div class="text-center d-lg-none">
                            <a href="{{ route('login') }}" class="text-success text-decoration-none fw-semibold">Déjà un compte ? Se connecter</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.role-option').forEach(el => {
            el.addEventListener('click', () => {
                document.querySelectorAll('.role-option').forEach(o => o.classList.remove('active'));
                el.classList.add('active');
            });
            if (el.querySelector('input').checked) el.classList.add('active');
        });
    </script>
</body>
</html>
