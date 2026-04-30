@extends('layout')

@section('content')
    <h1>Companies</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Adresse</th>
                <th>Telephone</th>
                <th>Compte lie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
                <tr>
                    <td>{{ $company->nom }}</td>
                    <td>{{ $company->adresse }}</td>
                    <td>{{ $company->telephone }}</td>
                    <td>
                        <span class="badge bg-success">Oui</span>
                    </td>
                    <td>
                        <form action="{{ route('companies.destroy', $company->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette company ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($companies->isEmpty())
        <div class="alert alert-info">Aucune company avec compte cree pour le moment.</div>
    @endif
@endsection