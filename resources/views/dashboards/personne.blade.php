@extends('layout')

@section('page-title', 'Dashboard - Citoyen')

@section('content')
    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Total signalements</div>
                        <div class="stat-number text-success">{{ $totalSignalements }}</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-flag"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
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
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">En cours</div>
                        <div class="stat-number text-warning">{{ $enCours }}</div>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Terminés</div>
                        <div class="stat-number text-primary">{{ $termines }}</div>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-check2-all"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions + Chart --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="card-body text-center py-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <h5 class="fw-bold">Nouveau signalement</h5>
                    <p class="text-muted small">Signalez un problème de propreté dans votre quartier</p>
                    <a href="{{ route('signalements.create') }}" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-camera me-2"></i>Créer
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="card-body text-center py-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="bi bi-list-check"></i>
                    </div>
                    <h5 class="fw-bold">Mes signalements</h5>
                    <p class="text-muted small">Consultez l'état de vos signalements</p>
                    <a href="{{ route('signalements.index') }}" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-eye me-2"></i>Voir tout
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Répartition des statuts</div>
                <div class="card-body">
                    @if($totalSignalements > 0)
                        <div class="chart-container" style="height: 200px;">
                            <canvas id="statutChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-pie-chart fs-2 d-block mb-2"></i>
                            <small>Pas de données</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Table --}}
    <div class="content-card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-clock-history me-2"></i>Derniers signalements</span>
            <a href="{{ route('signalements.index') }}" class="btn btn-sm btn-outline-success rounded-pill">Voir tout</a>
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
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSignalements as $s)
                                <tr>
                                    <td class="fw-medium">{{ Str::limit($s->description, 40) }}</td>
                                    <td><i class="bi bi-geo-alt text-muted me-1"></i>{{ $s->location }}</td>
                                    <td>
                                        <span class="category-badge">
                                            @switch($s->categorie)
                                                @case('dechets') 🗑️ Déchets @break
                                                @case('graffiti') 🎨 Graffiti @break
                                                @case('eclairage') 💡 Éclairage @break
                                                @case('voirie') 🛣️ Voirie @break
                                                @default 📋 Autre
                                            @endswitch
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge priority-{{ $s->priorite }}">{{ ucfirst($s->priorite) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $s->statut->color() }}{{ $s->statut->value === 'en cours' ? ' text-dark' : '' }}">
                                            <i class="bi {{ $s->statut->icon() }} me-1"></i>{{ $s->statut->label() }}
                                        </span>
                                    </td>
                                    <td class="text-muted" style="font-size:0.85rem;">{{ $s->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox d-block"></i>
                    <h6 class="text-muted mt-2">Aucun signalement pour le moment</h6>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    @if($totalSignalements > 0)
    new Chart(document.getElementById('statutChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                data: {!! json_encode($chartData['data']) !!},
                backgroundColor: {!! json_encode($chartData['colors']) !!},
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyleWidth: 10, font: { size: 11 } } }
            }
        }
    });
    @endif
</script>
@endpush
