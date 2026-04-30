@extends('layout')

@section('page-title', 'Dashboard - Entreprise')

@section('content')
    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Signalements assignés</div>
                        <div class="stat-number text-success">{{ $totalAssignes }}</div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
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
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted mb-1" style="font-size:0.82rem;">Terminés</div>
                        <div class="stat-number text-primary">{{ $termines }}</div>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart + Action --}}
    <div class="row g-4 mb-4">
        <div class="col-md-5">
            <div class="content-card h-100">
                <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Répartition des statuts</div>
                <div class="card-body">
                    @if($totalAssignes > 0)
                        <div class="chart-container">
                            <canvas id="companyStatutChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-pie-chart fs-1 d-block mb-2"></i>
                            <small>Aucune donnée à afficher</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="content-card h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center py-5">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3" style="width:64px;height:64px;font-size:1.6rem;">
                        <i class="bi bi-list-task"></i>
                    </div>
                    <h4 class="fw-bold">Gérer mes signalements</h4>
                    <p class="text-muted">Consultez les signalements qui vous sont assignés et mettez à jour leur statut</p>
                    <div>
                        <a href="{{ route('companies.signalements', $company->id) }}" class="btn btn-success rounded-pill px-5 py-2">
                            <i class="bi bi-arrow-right me-2"></i>Consulter les signalements
                        </a>
                    </div>

                    @if($totalAssignes > 0)
                        <div class="row mt-4 pt-3 border-top">
                            <div class="col-4">
                                <div class="text-info fw-bold fs-4">{{ $assignes }}</div>
                                <small class="text-muted">Nouveaux</small>
                            </div>
                            <div class="col-4">
                                <div class="text-warning fw-bold fs-4">{{ $enCours }}</div>
                                <small class="text-muted">En cours</small>
                            </div>
                            <div class="col-4">
                                <div class="text-success fw-bold fs-4">{{ $termines }}</div>
                                <small class="text-muted">Terminés</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Table --}}
    <div class="content-card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-list-ul me-2"></i>Signalements récents</span>
            <a href="{{ route('companies.signalements', $company->id) }}" class="btn btn-sm btn-outline-success rounded-pill">Voir tous</a>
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
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSignalements as $s)
                                <tr>
                                    <td class="fw-medium">{{ Str::limit($s->description, 35) }}</td>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox d-block"></i>
                    <h6 class="text-muted mt-2">Aucun signalement assigné</h6>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    @if($totalAssignes > 0)
    new Chart(document.getElementById('companyStatutChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                data: {!! json_encode($chartData['data']) !!},
                backgroundColor: {!! json_encode($chartData['colors']) !!},
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyleWidth: 10, font: { size: 11 } } } }
        }
    });
    @endif
</script>
@endpush
