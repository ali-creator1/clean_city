@extends('layout')

@section('page-title', 'Gestion des signalements')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0">Tous les signalements</h4>
            <small class="text-muted">Gérez et assignez les signalements aux entreprises de nettoyage</small>
        </div>
        <span class="badge bg-success fs-6 rounded-pill px-3">{{ $signalements->total() }} signalement{{ $signalements->total() > 1 ? 's' : '' }}</span>
    </div>

    {{-- Filter Bar --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('baladiyas.signalements') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold"><i class="bi bi-search me-1"></i>Recherche</label>
                    <input type="text" name="search" class="form-control" placeholder="Description, localisation..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold"><i class="bi bi-funnel me-1"></i>Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="en attente" {{ request('statut') == 'en attente' ? 'selected' : '' }}>En attente</option>
                        <option value="assigné" {{ request('statut') == 'assigné' ? 'selected' : '' }}>Assigné</option>
                        <option value="en cours" {{ request('statut') == 'en cours' ? 'selected' : '' }}>En cours</option>
                        <option value="terminé" {{ request('statut') == 'terminé' ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold"><i class="bi bi-tag me-1"></i>Catégorie</label>
                    <select name="categorie" class="form-select">
                        <option value="">Toutes</option>
                        <option value="dechets" {{ request('categorie') == 'dechets' ? 'selected' : '' }}>Déchets</option>
                        <option value="graffiti" {{ request('categorie') == 'graffiti' ? 'selected' : '' }}>Graffiti</option>
                        <option value="eclairage" {{ request('categorie') == 'eclairage' ? 'selected' : '' }}>Éclairage</option>
                        <option value="voirie" {{ request('categorie') == 'voirie' ? 'selected' : '' }}>Voirie</option>
                        <option value="autre" {{ request('categorie') == 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold"><i class="bi bi-exclamation-triangle me-1"></i>Priorité</label>
                    <select name="priorite" class="form-select">
                        <option value="">Toutes</option>
                        <option value="basse" {{ request('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                        <option value="normale" {{ request('priorite') == 'normale' ? 'selected' : '' }}>Normale</option>
                        <option value="haute" {{ request('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                        <option value="urgente" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 flex-fill">
                        <i class="bi bi-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('baladiyas.signalements') }}" class="btn btn-outline-secondary rounded-pill px-3" title="Réinitialiser">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="content-card">
        <div class="card-body">
            @if($signalements->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Description</th>
                                <th>Localisation</th>
                                <th>Catégorie</th>
                                <th>Priorité</th>
                                <th>Citoyen</th>
                                <th>Statut</th>
                                <th>Entreprise</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($signalements as $signalement)
                                <tr>
                                    <td class="text-muted fw-medium">{{ $signalement->id }}</td>
                                    <td>
                                        <span class="fw-medium">{{ Str::limit($signalement->description, 30) }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt text-muted me-1"></i>{{ Str::limit($signalement->location, 20) }}
                                    </td>
                                    <td>
                                        <span class="category-badge">
                                            @switch($signalement->categorie)
                                                @case('dechets') 🗑️ Déchets @break
                                                @case('graffiti') 🎨 Graffiti @break
                                                @case('eclairage') 💡 Éclairage @break
                                                @case('voirie') 🛣️ Voirie @break
                                                @default 📋 Autre
                                            @endswitch
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge priority-{{ $signalement->priorite }}">
                                            {{ ucfirst($signalement->priorite) }}
                                        </span>
                                    </td>
                                    <td>{{ $signalement->personne->nom }}</td>
                                    <td>
                                        <span class="badge bg-{{ $signalement->statut->color() }}{{ $signalement->statut->value === 'en cours' ? ' text-dark' : '' }}">
                                            <i class="bi {{ $signalement->statut->icon() }} me-1"></i>{{ $signalement->statut->label() }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($signalement->company)
                                            <span class="fw-medium text-success">{{ $signalement->company->nom }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-muted" style="font-size:0.82rem;">{{ $signalement->created_at->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end align-items-center">
                                            {{-- Assign dropdown --}}
                                            <div class="dropdown">
                                                <button class="btn btn-outline-success btn-sm rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Assigner">
                                                    <i class="bi bi-person-check"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end p-3" style="min-width:280px;">
                                                    <h6 class="dropdown-header px-0">Assigner à une entreprise</h6>
                                                    <form action="{{ route('baladiyas.assigner', $signalement->id) }}" method="POST">
                                                        @csrf
                                                        <select name="company_id" class="form-select form-select-sm mb-2" required>
                                                            <option value="">-- Choisir --</option>
                                                            @foreach($companies as $company)
                                                                <option value="{{ $company->id }}" {{ $signalement->company_id == $company->id ? 'selected' : '' }}>
                                                                    {{ $company->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill">
                                                            <i class="bi bi-check me-1"></i>Assigner
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            {{-- Delete --}}
                                            <form action="{{ route('baladiyas.signalements.destroy', $signalement->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce signalement ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $signalements->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox d-block"></i>
                    <h5 class="fw-bold text-muted mt-2">Aucun signalement trouvé</h5>
                    <p class="text-muted">Essayez de modifier vos filtres de recherche</p>
                    <a href="{{ route('baladiyas.signalements') }}" class="btn btn-outline-success rounded-pill px-4">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Réinitialiser les filtres
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
