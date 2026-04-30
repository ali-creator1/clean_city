@extends('layout')

@section('page-title', 'Nouveau signalement')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('signalements.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill me-3">
                    <i class="bi bi-arrow-left me-1"></i>Retour
                </a>
                <div>
                    <h4 class="fw-bold mb-0">Nouveau signalement</h4>
                    <small class="text-muted">Signalez un problème de propreté dans votre quartier</small>
                </div>
            </div>

            <div class="content-card">
                <div class="card-body p-4">
                    <form action="{{ route('signalements.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            {{-- Catégorie --}}
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-tag me-1"></i>Catégorie</label>
                                <select name="categorie" class="form-select" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="dechets" {{ old('categorie') == 'dechets' ? 'selected' : '' }}>🗑️ Déchets</option>
                                    <option value="graffiti" {{ old('categorie') == 'graffiti' ? 'selected' : '' }}>🎨 Graffiti</option>
                                    <option value="eclairage" {{ old('categorie') == 'eclairage' ? 'selected' : '' }}>💡 Éclairage</option>
                                    <option value="voirie" {{ old('categorie') == 'voirie' ? 'selected' : '' }}>🛣️ Voirie</option>
                                    <option value="autre" {{ old('categorie') == 'autre' ? 'selected' : '' }}>📋 Autre</option>
                                </select>
                            </div>

                            {{-- Priorité --}}
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-exclamation-triangle me-1"></i>Priorité</label>
                                <select name="priorite" class="form-select" required>
                                    <option value="basse" {{ old('priorite') == 'basse' ? 'selected' : '' }}>🟢 Basse</option>
                                    <option value="normale" {{ old('priorite', 'normale') == 'normale' ? 'selected' : '' }}>🔵 Normale</option>
                                    <option value="haute" {{ old('priorite') == 'haute' ? 'selected' : '' }}>🟠 Haute</option>
                                    <option value="urgente" {{ old('priorite') == 'urgente' ? 'selected' : '' }}>🔴 Urgente</option>
                                </select>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-card-text me-1"></i>Description</label>
                                <textarea name="description" class="form-control" rows="4" required
                                    placeholder="Décrivez le problème en détail (emplacement exact, gravité, etc.)">{{ old('description') }}</textarea>
                                <div class="form-text">Minimum 5 caractères</div>
                            </div>

                            {{-- Location --}}
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-geo-alt me-1"></i>Localisation</label>
                                <input type="text" name="location" class="form-control" required
                                    value="{{ old('location') }}"
                                    placeholder="Ex: Rue Mohamed V, Quartier Hassan, Rabat">
                            </div>

                            {{-- Photo --}}
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-camera me-1"></i>Photo (optionnel)</label>
                                <div class="photo-upload-zone" onclick="document.getElementById('photo-input').click()">
                                    <div id="photo-placeholder">
                                        <i class="bi bi-cloud-arrow-up fs-1 text-muted d-block mb-2"></i>
                                        <p class="text-muted mb-0">Cliquez pour ajouter une photo</p>
                                        <small class="text-muted">JPG, JPEG, PNG — Max 2 Mo</small>
                                    </div>
                                    <img id="photo-preview" class="photo-preview d-none" alt="Preview">
                                </div>
                                <input type="file" name="photo" id="photo-input" class="d-none" accept="image/jpg,image/jpeg,image/png">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('signalements.index') }}" class="btn btn-outline-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-send me-2"></i>Envoyer le signalement
                            </button>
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
