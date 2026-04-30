@extends('layout')

@section('page-title', 'Modifier le signalement')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('signalements.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill me-3">
                    <i class="bi bi-arrow-left me-1"></i>Retour
                </a>
                <div>
                    <h4 class="fw-bold mb-0">Modifier le signalement</h4>
                    <small class="text-muted">Mettez à jour les informations du signalement #{{ $signalement->id }}</small>
                </div>
            </div>

            <div class="content-card">
                <div class="card-body p-4">
                    <form action="{{ route('signalements.update', $signalement->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- Catégorie --}}
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-tag me-1"></i>Catégorie</label>
                                <select name="categorie" class="form-select" required>
                                    <option value="dechets" {{ old('categorie', $signalement->categorie) == 'dechets' ? 'selected' : '' }}>🗑️ Déchets</option>
                                    <option value="graffiti" {{ old('categorie', $signalement->categorie) == 'graffiti' ? 'selected' : '' }}>🎨 Graffiti</option>
                                    <option value="eclairage" {{ old('categorie', $signalement->categorie) == 'eclairage' ? 'selected' : '' }}>💡 Éclairage</option>
                                    <option value="voirie" {{ old('categorie', $signalement->categorie) == 'voirie' ? 'selected' : '' }}>🛣️ Voirie</option>
                                    <option value="autre" {{ old('categorie', $signalement->categorie) == 'autre' ? 'selected' : '' }}>📋 Autre</option>
                                </select>
                            </div>

                            {{-- Priorité --}}
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-exclamation-triangle me-1"></i>Priorité</label>
                                <select name="priorite" class="form-select" required>
                                    <option value="basse" {{ old('priorite', $signalement->priorite) == 'basse' ? 'selected' : '' }}>🟢 Basse</option>
                                    <option value="normale" {{ old('priorite', $signalement->priorite) == 'normale' ? 'selected' : '' }}>🔵 Normale</option>
                                    <option value="haute" {{ old('priorite', $signalement->priorite) == 'haute' ? 'selected' : '' }}>🟠 Haute</option>
                                    <option value="urgente" {{ old('priorite', $signalement->priorite) == 'urgente' ? 'selected' : '' }}>🔴 Urgente</option>
                                </select>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-card-text me-1"></i>Description</label>
                                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $signalement->description) }}</textarea>
                                <div class="form-text">Minimum 5 caractères</div>
                            </div>

                            {{-- Location --}}
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-geo-alt me-1"></i>Localisation</label>
                                <input type="text" name="location" class="form-control" required
                                    value="{{ old('location', $signalement->location) }}">
                            </div>

                            {{-- Photo --}}
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-camera me-1"></i>Photo</label>
                                @if($signalement->photo)
                                    <div class="mb-3 d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/signalements/' . $signalement->photo) }}" class="photo-preview" alt="Photo actuelle">
                                        <div>
                                            <span class="badge bg-light text-dark"><i class="bi bi-check-circle text-success me-1"></i>Photo actuelle</span>
                                            <p class="text-muted small mb-0 mt-1">Uploadez une nouvelle photo pour la remplacer</p>
                                        </div>
                                    </div>
                                @endif
                                <div class="photo-upload-zone" onclick="document.getElementById('photo-input').click()">
                                    <div id="photo-placeholder">
                                        <i class="bi bi-cloud-arrow-up fs-1 text-muted d-block mb-2"></i>
                                        <p class="text-muted mb-0">{{ $signalement->photo ? 'Cliquez pour remplacer la photo' : 'Cliquez pour ajouter une photo' }}</p>
                                        <small class="text-muted">JPG, JPEG, PNG — Max 2 Mo</small>
                                    </div>
                                    <img id="photo-preview" class="photo-preview d-none" alt="Preview">
                                </div>
                                <input type="file" name="photo" id="photo-input" class="d-none" accept="image/jpg,image/jpeg,image/png">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <span class="text-muted align-self-center" style="font-size:0.85rem;">
                                <i class="bi bi-clock me-1"></i>Créé le {{ $signalement->created_at->format('d/m/Y à H:i') }}
                            </span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('signalements.index') }}" class="btn btn-outline-secondary px-4">Annuler</a>
                                <button type="submit" class="btn btn-warning px-4">
                                    <i class="bi bi-pencil me-2"></i>Mettre à jour
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('photo-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photo-preview').src = e.target.result;
                document.getElementById('photo-preview').classList.remove('d-none');
                document.getElementById('photo-placeholder').classList.add('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
