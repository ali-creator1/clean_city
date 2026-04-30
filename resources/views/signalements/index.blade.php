@extends('layout')

@section('page-title', 'Mes signalements')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0">Mes signalements</h4>
            <small class="text-muted">Consultez et gérez tous vos signalements</small>
        </div>
        <a href="{{ route('signalements.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-lg me-2"></i>Nouveau signalement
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
                                <th>Statut</th>
                                <th>Entreprise</th>
                                <th>Photo</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($signalements as $signalement)
                                <tr>
                                    <td>
                                        <span class="fw-medium">{{ Str::limit($signalement->description, 35) }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt text-muted me-1"></i>{{ Str::limit($signalement->location, 25) }}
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
                                    <td>
                                        <span class="badge bg-{{ $signalement->statut->color() }}{{ $signalement->statut->value === 'en cours' ? ' text-dark' : '' }}">
                                            <i class="bi {{ $signalement->statut->icon() }} me-1"></i>{{ $signalement->statut->label() }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($signalement->company)
                                            <span class="fw-medium">{{ $signalement->company->nom }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($signalement->photo)
                                            <img src="{{ asset('storage/signalements/' . $signalement->photo) }}" 
                                                 width="45" height="45" class="rounded-3" style="object-fit:cover;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-muted" style="font-size:0.85rem;">{{ $signalement->created_at->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <a href="{{ route('signalements.edit', $signalement->id) }}" 
                                               class="btn btn-outline-warning btn-sm rounded-pill" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('signalements.destroy', $signalement->id) }}" method="POST" class="d-inline"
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
                    <h5 class="fw-bold text-muted mt-2">Aucun signalement</h5>
                    <p class="text-muted">Vous n'avez pas encore créé de signalement.</p>
                    <a href="{{ route('signalements.create') }}" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-plus-lg me-2"></i>Créer mon premier signalement
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
