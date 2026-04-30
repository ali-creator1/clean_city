@extends('layout')

@section('page-title', 'Dashboard - Municipalité')

@section('content')
    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Total</div>
                        <div class="stat-number text-success">{{ $totalSignalements }}</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-flag"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">En attente</div>
                        <div class="stat-number" style="color:#6c757d;">{{ $enAttente }}</div>
                    </div>
                    <div class="stat-icon" style="background:rgba(108,117,125,0.1);color:#6c757d;">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Assignés</div>
                        <div class="stat-number text-info">{{ $assignes }}</div>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-truck"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Terminés</div>
                        <div class="stat-number" style="color:#198754;">{{ $termines }}</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Statuts</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="statutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="card-header"><i class="bi bi-bar-chart me-2"></i>Par mois (6 derniers)</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="card-header"><i class="bi bi-tags me-2"></i>Par catégorie</div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="content-card">
                <div class="card-body text-center py-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h5 class="fw-bold">Gestion des signalements</h5>
                    <p class="text-muted small">Consultez et assignez les signalements aux entreprises</p>
                    <a href="{{ route('baladiyas.signalements') }}" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-arrow-right me-2"></i>Gérer
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="content-card">
                <div class="card-body text-center py-4">
                    <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto mb-3">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h5 class="fw-bold">Gérer les entreprises</h5>
                    <p class="text-muted small">Voir les entreprises de nettoyage disponibles</p>
                    <a href="{{ route('companies.index') }}" class="btn btn-info rounded-pill px-4 text-white">
                        <i class="bi bi-gear me-2"></i>Gérer
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Table --}}
    <div class="content-card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-list-ul me-2"></i>Derniers signalements</span>
            <a href="{{ route('baladiyas.signalements') }}" class="btn btn-sm btn-outline-success rounded-pill">Gérer</a>
        </div>
        <div class="card-body">
            @if($recentSignalements->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Localisation</th>
                                <th>Catégorie</th>
                                <th>Priorité</th>
                                <th>Citoyen</th>
                                <th>Statut</th>
                                <th>Entreprise</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSignalements as $s)
                                <tr>
                                    <td class="fw-medium">{{ Str::limit($s->description, 30) }}</td>
                                    <td><i class="bi bi-geo-alt text-muted me-1"></i>{{ Str::limit($s->location, 20) }}</td>
                                    <td>
                                        <span class="category-badge">
                                            @switch($s->categorie)
                                                @case('dechets') 🗑️ @break
                                                @case('graffiti') 🎨 @break
                                                @case('eclairage') 💡 @break
                                                @case('voirie') 🛣️ @break
                                                @default 📋
                                            @endswitch
                                            {{ ucfirst($s->categorie) }}
                                        </span>
                                    </td>
                                    <td><span class="badge priority-{{ $s->priorite }}">{{ ucfirst($s->priorite) }}</span></td>
                                    <td>{{ $s->personne->nom }}</td>
                                    <td>
                                        <span class="badge bg-{{ $s->statut->color() }}{{ $s->statut->value === 'en cours' ? ' text-dark' : '' }}">
                                            <i class="bi {{ $s->statut->icon() }} me-1"></i>{{ $s->statut->label() }}
                                        </span>
                                    </td>
                                    <td>{{ $s->company ? $s->company->nom : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox d-block"></i>
                    <h6 class="text-muted mt-2">Aucun signalement</h6>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Statut donut chart
    new Chart(document.getElementById('statutChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($statutChartData['labels']) !!},
            datasets: [{
                data: {!! json_encode($statutChartData['data']) !!},
                backgroundColor: {!! json_encode($statutChartData['colors']) !!},
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, pointStyleWidth: 10, font: { size: 10 } } } }
        }
    });

    // Monthly bar chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyChartData['labels']) !!},
            datasets: [{
                label: 'Signalements',
                data: {!! json_encode($monthlyChartData['data']) !!},
                backgroundColor: 'rgba(32,201,151,0.7)',
                borderRadius: 8, borderSkipped: false,
                barThickness: 28
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } }, grid: { color: '#f0f0f0' } },
                x: { ticks: { font: { size: 9 } }, grid: { display: false } }
            }
        }
    });

    // Category donut chart
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryChartData['labels']) !!},
            datasets: [{
                data: {!! json_encode($categoryChartData['data']) !!},
                backgroundColor: {!! json_encode($categoryChartData['colors']) !!},
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, pointStyleWidth: 10, font: { size: 10 } } } }
        }
    });
</script>
@endpush
