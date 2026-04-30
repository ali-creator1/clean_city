@extends('layout')

@section('content')
    <h1>Ajouter une baladiya</h1>

    <form action="{{ route('baladiyas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Wilaya :</label>
            <input type="text" name="wilaya" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
@endsection
