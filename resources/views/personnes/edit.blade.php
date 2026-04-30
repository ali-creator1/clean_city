@extends('layout')

@section('content')
    <h1>Modifier la personne</h1>

    <form action="{{ route('personnes.update', $personne->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-control" value="{{ $personne->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" value="{{ $personne->email }}" required>
        </div>
        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="telephone" class="form-control" value="{{ $personne->telephone }}">
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
    </form>
@endsection
