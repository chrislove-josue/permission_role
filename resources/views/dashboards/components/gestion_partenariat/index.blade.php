@extends('layouts.app')

@section('content')
@can('gestion partenariat')
    <a href="{{ route('dashboard.partenariat.create') }}" class="btn btn-primary">Ajouter un partenariat</a>
@endcan

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($partenariats as $partenariat)
            <tr>
                <td>{{ $partenariat->nom }}</td>
                <td>{{ $partenariat->description }}</td>
                <td>
                    @can('gestion partenariat')
                        <a href="{{ route('dashboard.partenariat.edit', $partenariat) }}">Modifier</a>
                        <form action="{{ route('dashboard.partenariat.destroy', $partenariat) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
