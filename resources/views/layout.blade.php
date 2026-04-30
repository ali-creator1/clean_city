<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanCity - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root { --sidebar-width: 260px; --cc-green: #198754; --cc-dark: #0f5132; --cc-accent: #20c997; }
        * { font-family: 'Inter', 'Segoe UI', sans-serif; }
        body { background: #f0f2f5; }

        /* Sidebar */
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0; background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%); color: #fff; z-index: 1000; transition: all 0.3s; overflow-y: auto; }
        .sidebar-brand { padding: 24px 20px; font-size: 1.4rem; font-weight: 800; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-brand i { color: var(--cc-accent); }
        .sidebar-menu { padding: 15px 0; }
        .sidebar-label { padding: 10px 20px 5px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35); font-weight: 600; }
        .sidebar-link { display: flex; align-items: center; padding: 11px 20px; color: rgba(255,255,255,0.65); text-decoration: none; transition: all 0.25s ease; border-left: 3px solid transparent; font-size: 0.92rem; }
        .sidebar-link:hover { background: rgba(255,255,255,0.06); color: #fff; border-left-color: var(--cc-accent); }
        .sidebar-link.active { background: rgba(32,201,151,0.12); color: var(--cc-accent); border-left-color: var(--cc-accent); font-weight: 600; }
        .sidebar-link i { width: 22px; margin-right: 12px; font-size: 1.1rem; }

        /* Top navbar */
        .top-navbar { margin-left: var(--sidebar-width); height: 65px; background: #fff; border-bottom: 1px solid #e9ecef; display: flex; align-items: center; padding: 0 30px; position: sticky; top: 0; z-index: 999; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .top-navbar .user-info { margin-left: auto; display: flex; align-items: center; gap: 15px; }
        .user-avatar { width: 38px; height: 38px; border-radius: 12px; background: linear-gradient(135deg, var(--cc-green), var(--cc-accent)); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; }

        /* Main content */
        .main-content { margin-left: var(--sidebar-width); padding: 30px; min-height: calc(100vh - 65px); }

        /* Cards */
        .stat-card { border: none; border-radius: 16px; padding: 24px; background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.04); transition: all 0.3s ease; position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; right: 0; width: 120px; height: 120px; border-radius: 50%; opacity: 0.05; transform: translate(30px, -30px); }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .stat-number { font-size: 1.8rem; font-weight: 800; }
        .content-card { border: none; border-radius: 16px; background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.04); overflow: hidden; }
        .content-card .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; font-weight: 700; }
        .content-card .card-body { padding: 24px; }

        /* Tables */
        .table th { font-weight: 600; font-size: 0.8rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.5px; border-bottom-width: 1px; }
        .table td { vertical-align: middle; font-size: 0.9rem; }
        .badge { border-radius: 8px; padding: 5px 12px; font-weight: 500; font-size: 0.78rem; }

        /* Priority badges */
        .priority-basse { background: #e8f5e9; color: #2e7d32; }
        .priority-normale { background: #e3f2fd; color: #1565c0; }
        .priority-haute { background: #fff3e0; color: #e65100; }
        .priority-urgente { background: #ffebee; color: #c62828; }

        /* Category badges */
        .category-badge { background: #f8f9fa; border: 1px solid #e9ecef; color: #495057; border-radius: 20px; padding: 4px 12px; font-size: 0.78rem; }

        /* Form styles */
        .form-label { font-weight: 600; font-size: 0.88rem; color: #344054; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 10px; border: 1.5px solid #e0e0e0; padding: 10px 14px; transition: all 0.2s; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { border-color: var(--cc-accent); box-shadow: 0 0 0 3px rgba(32,201,151,0.15); }
        .form-text { font-size: 0.8rem; color: #667085; }

        /* Buttons */
        .btn { border-radius: 10px; font-weight: 500; transition: all 0.25s ease; }
        .btn-success { background: linear-gradient(135deg, var(--cc-green), var(--cc-accent)); border: none; }
        .btn-success:hover { background: linear-gradient(135deg, var(--cc-dark), var(--cc-green)); transform: translateY(-1px); box-shadow: 0 4px 15px rgba(25,135,84,0.3); }

        /* Alert animations */
        .alert { border: none; border-radius: 12px; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        /* Chart container */
        .chart-container { position: relative; height: 250px; }

        /* Filter bar */
        .filter-bar { background: #fff; border-radius: 16px; padding: 20px 24px; margin-bottom: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }

        /* Photo preview */
        .photo-preview { width: 120px; height: 120px; border-radius: 12px; object-fit: cover; border: 2px solid #e9ecef; }
        .photo-upload-zone { border: 2px dashed #d0d5dd; border-radius: 12px; padding: 30px; text-align: center; cursor: pointer; transition: all 0.2s; background: #fafafa; }
        .photo-upload-zone:hover { border-color: var(--cc-accent); background: #f0fdf4; }

        /* Empty state */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 3rem; color: #d0d5dd; margin-bottom: 12px; }

        /* Pagination */
        .pagination { gap: 4px; }
        .page-link { border-radius: 8px !important; border: none; color: #344054; font-size: 0.88rem; padding: 6px 12px; }
        .page-item.active .page-link { background: var(--cc-green); color: #fff; }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .top-navbar, .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-recycle me-2"></i>CleanCity
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>

            @auth
                @if(Auth::user()->role === 'personne')
                    <div class="sidebar-label">Citoyen</div>
                    <a href="{{ route('signalements.create') }}" class="sidebar-link {{ request()->routeIs('signalements.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i> Nouveau signalement
                    </a>
                    <a href="{{ route('signalements.index') }}" class="sidebar-link {{ request()->routeIs('signalements.index') || request()->routeIs('signalements.edit') ? 'active' : '' }}">
                        <i class="bi bi-list-check"></i> Mes signalements
                    </a>
                @endif

                @if(Auth::user()->role === 'baladiya')
                    <div class="sidebar-label">Municipalité</div>
                    <a href="{{ route('baladiyas.signalements') }}" class="sidebar-link {{ request()->routeIs('baladiyas.signalements') ? 'active' : '' }}">
                        <i class="bi bi-inbox"></i> Tous les signalements
                    </a>
                    <a href="{{ route('companies.index') }}" class="sidebar-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <i class="bi bi-briefcase"></i> Entreprises
                    </a>
                @endif

                @if(Auth::user()->role === 'company')
                    <div class="sidebar-label">Entreprise</div>
                    @php($companyModel = \App\Models\Company::where('user_id', Auth::id())->first())
                    @if($companyModel)
                        <a href="{{ route('companies.signalements', $companyModel->id) }}" class="sidebar-link {{ request()->routeIs('companies.signalements') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check"></i> Signalements assignés
                        </a>
                    @endif
                @endif
            @endauth
        </div>
    </aside>

    <div class="top-navbar">
        <button class="btn btn-link d-lg-none me-2" onclick="document.querySelector('.sidebar').classList.toggle('show')">
            <i class="bi bi-list fs-4"></i>
        </button>
        <h5 class="mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h5>
        <div class="user-info">
            @auth
                <div class="text-end d-none d-md-block">
                    <div class="fw-semibold" style="font-size:0.9rem;">{{ Auth::user()->name }}</div>
                    <small class="text-muted">{{ ucfirst(Auth::user()->role) }}</small>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" title="Déconnexion">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            @endauth
        </div>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p class="mb-0"><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>