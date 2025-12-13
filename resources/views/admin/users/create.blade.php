@extends('layouts.app')
@section('title','Créer un utilisateur')

@section('content')
<div class="max-w-lg p-6 mx-auto bg-white rounded shadow">

    <h2 class="mb-4 text-xl font-bold">Créer un utilisateur</h2>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <label class="block font-semibold">Nom</label>
        <input type="text" name="name" class="w-full p-2 mb-3 border rounded" required>

        <label class="block font-semibold">Email</label>
        <input type="email" name="email" class="w-full p-2 mb-3 border rounded" required>

        <label class="block font-semibold">Mot de passe</label>
        <input type="password" name="password" class="w-full p-2 mb-3 border rounded" required>

        <label class="block font-semibold">Rôle</label>
        <select name="role" class="w-full p-2 mb-3 border rounded" required>
            @foreach($roles as $role)
            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
            @endforeach
        </select>

        <button class="px-4 py-2 text-white bg-blue-600 rounded">Créer</button>
    </form>

</div>
@endsection
