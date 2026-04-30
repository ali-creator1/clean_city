@extends('layout')

@section('content')
    <h1>Baladiyas</h1>
    <a href="{{ route('baladiyas.create') }}" class="btn btn-primary mb-3">Ajouter une baladiya</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Wilaya</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($baladiyas as $baladiya)
                <tr>
                    <td>{{ $baladiya->nom }}</td>
                    <td>{{ $baladiya->wilaya }}</td>
                    <td>
                        <a href="{{ route('baladiyas.edit', $baladiya->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('baladiyas.destroy', $baladiya->id) }}" method="POST" style="display:inline;">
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
