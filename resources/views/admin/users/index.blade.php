@extends('layouts.app')
@section('title','Gestion des utilisateurs')

@section('content')
<div class="max-w-5xl p-6 mx-auto bg-white rounded shadow">

    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Utilisateurs</h2>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 text-white bg-blue-600 rounded">
            + Ajouter un utilisateur
        </a>
    </div>

    <table class="w-full border table-auto">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">Nom</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">Rôle</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td class="p-2 border">{{ $u->name }}</td>
                    <td class="p-2 border">{{ $u->email }}</td>
                    <td class="p-2 border">
                        {{ $u->roles->pluck('name')->join(', ') ?: 'Aucun' }}
                    </td>
                    <td class="p-2 text-center border">
                        <a href="{{ route('admin.users.edit',$u->id) }}" class="px-3 py-1 text-white bg-yellow-500 rounded">
                            Modifier
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
