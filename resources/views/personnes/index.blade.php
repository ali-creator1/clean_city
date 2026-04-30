@extends('layout')

@section('content')
    <h1>Personnes</h1>
    <a href="{{ route('personnes.create') }}" class="btn btn-primary mb-3">Ajouter une personne</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personnes as $personne)
                <tr>
                    <td>{{ $personne->nom }}</td>
                    <td>{{ $personne->email }}</td>
                    <td>{{ $personne->telephone }}</td>
                    <td>
                        <a href="{{ route('personnes.edit', $personne->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('personnes.destroy', $personne->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
