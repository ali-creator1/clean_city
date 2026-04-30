<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanCity - Propreté Urbaine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --cc-green: #198754; --cc-dark: #0f5132; --cc-light: #d1e7dd; }
        body { font-family: 'Segoe UI', sans-serif; }
        .navbar { backdrop-filter: blur(10px); background: rgba(255,255,255,0.95) !important; }
        .hero-section {
            background: linear-gradient(135deg, var(--cc-green) 0%, #20c997 50%, #0dcaf0 100%);
            min-height: 92vh; display: flex; align-items: center;
            position: relative; overflow: hidden;
        }
        .hero-section::before {
            content: ''; position: absolute; top: -50%; right: -20%;
            width: 600px; height: 600px; border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .hero-section::after {
            content: ''; position: absolute; bottom: -30%; left: -10%;
            width: 400px; height: 400px; border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }
        .hero-title { font-size: 3.5rem; font-weight: 800; line-height: 1.1; }
        .hero-subtitle { font-size: 1.25rem; opacity: 0.9; }
        .btn-hero { padding: 14px 40px; font-size: 1.1rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; }
        .btn-hero:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
        .feature-card {
            border: none; border-radius: 16px; padding: 40px 30px; text-align: center;
            transition: all 0.3s; background: #fff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        }
        .feature-card:hover { transform: translateY(-8px); box-shadow: 0 12px 40px rgba(0,0,0,0.12); }
        .feature-icon {
            width: 80px; height: 80px; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 2rem;
        }
        .stats-section { background: var(--cc-dark); }
        .stat-number { font-size: 2.5rem; font-weight: 800; }
        footer { background: #1a1a2e; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-4" href="/">
                <i class="bi bi-recycle me-2"></i>CleanCity
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill px-4">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-success rounded-pill px-4">Inscription</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero-section text-white">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge bg-white text-success px-3 py-2 rounded-pill mb-3 fs-6">
                        <i class="bi bi-shield-check me-1"></i> Plateforme de propreté urbaine
                    </span>
                    <h1 class="hero-title mb-4">Bienvenue dans<br><span style="color:#d1e7dd;">CleanCity</span></h1>
                    <p class="hero-subtitle mb-4">
                        Application de gestion des signalements de propreté urbaine.
                        Signalez, suivez et résolvez les problèmes de propreté dans votre ville.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-light text-success btn-hero">
                            <i class="bi bi-person-plus me-2"></i>Créer un compte
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-hero">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-5 mt-lg-0">
                    <div class="p-4">
                        <i class="bi bi-globe-americas" style="font-size:14rem;opacity:0.15;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5" style="background:#f8f9fa;">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold fs-1">Comment ça marche ?</h2>
                <p class="text-muted fs-5">Trois étapes simples pour une ville plus propre</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon bg-success bg-opacity-10 text-success"><i class="bi bi-camera"></i></div>
                        <h4 class="fw-bold">Signaler</h4>
                        <p class="text-muted">Les citoyens signalent les problèmes de propreté avec photo et localisation.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-building"></i></div>
                        <h4 class="fw-bold">Assigner</h4>
                        <p class="text-muted">La baladiya examine les signalements et assigne une entreprise de nettoyage.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-check2-circle"></i></div>
                        <h4 class="fw-bold">Résoudre</h4>
                        <p class="text-muted">L'entreprise intervient et met à jour le statut du signalement.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section py-5 text-white">
        <div class="container py-4">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="stat-number">100%</div>
                    <p class="mb-0 opacity-75">Gratuit</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number"><i class="bi bi-shield-check"></i></div>
                    <p class="mb-0 opacity-75">Sécurisé</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number"><i class="bi bi-lightning"></i></div>
                    <p class="mb-0 opacity-75">Rapide</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number"><i class="bi bi-people"></i></div>
                    <p class="mb-0 opacity-75">Collaboratif</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-white text-center">
        <div class="container">
            <p class="mb-0 opacity-50">&copy; 2026 CleanCity. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>