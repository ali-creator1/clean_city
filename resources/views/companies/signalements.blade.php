@extends('layout')

@section('page-title', 'Signalements assignés')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0">Signalements assignés</h4>
            <small class="text-muted">Entreprise : <span class="text-success fw-semibold">{{ $company->nom }}</span></small>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i>Retour au dashboard
        </a>
    </div>

    <div class="content-card">
        <div class="card-body">
            @if($signalements->count())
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
                                <th>Photo</th>
                                <th>Date</th>
                                <th class="text-end">Changer statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($signalements as $signalement)
                                <tr>
                                    <td class="fw-medium">{{ Str::limit($signalement->description, 35) }}</td>
                                    <td><i class="bi bi-geo-alt text-muted me-1"></i>{{ Str::limit($signalement->location, 20) }}</td>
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
                                        @if($signalement->photo)
                                            <img src="{{ asset('storage/signalements/' . $signalement->photo) }}"
                                                 width="45" height="45" class="rounded-3" style="object-fit:cover;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-muted" style="font-size:0.82rem;">{{ $signalement->created_at->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        @if($signalement->statut->value === 'terminé')
                                            <span class="badge bg-success rounded-pill px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i>Terminé
                                            </span>
                                        @else
                                            <form action="{{ route('companies.changerStatut', $signalement->id) }}" method="POST" class="d-flex gap-2 justify-content-end">
                                                @csrf
                                                <select name="statut" class="form-select form-select-sm rounded-pill" style="width:130px;">
                                                    <option value="en cours" {{ $signalement->statut->value === 'en cours' ? 'selected' : '' }}>🔄 En cours</option>
                                                    <option value="terminé" {{ $signalement->statut->value === 'terminé' ? 'selected' : '' }}>✅ Terminé</option>
                                                </select>
                                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">
                                                    <i class="bi bi-check2 me-1"></i>Valider
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-inbox d-block"></i>
                    <h5 class="fw-bold text-muted mt-2">Aucun signalement assigné</h5>
                    <p class="text-muted">Vous n'avez aucun signalement assigné pour le moment.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
