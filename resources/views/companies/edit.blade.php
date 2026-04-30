@extends('layout')

@section('content')
    <h1>Modifier la company</h1>

    <form action="{{ route('companies.update', $company->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-control" value="{{ $company->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Adresse :</label>
            <input type="text" name="adresse" class="form-control" value="{{ $company->adresse }}">
        </div>
        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="telephone" class="form-control" value="{{ $company->telephone }}">
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
    </form>
@endsection
