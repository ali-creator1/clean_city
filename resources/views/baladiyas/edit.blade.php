@extends('layout')

@section('content')
    <h1>Modifier la baladiya</h1>

    <form action="{{ route('baladiyas.update', $baladiya->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-control" value="{{ $baladiya->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Wilaya :</label>
            <input type="text" name="wilaya" class="form-control" value="{{ $baladiya->wilaya }}">
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
    </form>
@endsection
