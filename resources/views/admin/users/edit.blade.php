@extends('layouts.app')
@section('title','Modifier utilisateur')

@section('content')
<div class="max-w-xl p-6 mx-auto bg-white rounded shadow">

    <h2 class="mb-4 text-xl font-bold">Modifier {{ $user->name }}</h2>

    @if(session('success'))
        <div class="p-2 mb-4 text-green-800 bg-green-100 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update',$user->id) }}">
        @csrf
        @method('PUT')

        <label class="block font-semibold">Nom</label>
        <input type="text" name="name" value="{{ $user->name }}" class="w-full p-2 mb-3 border rounded">

        <label class="block font-semibold">Email</label>
        <input type="email" name="email" value="{{ $user->email }}" class="w-full p-2 mb-3 border rounded">

        <label class="block font-semibold">Rôle</label>
        <select name="role" class="w-full p-2 mb-3 border rounded">
            @foreach($roles as $role)
                <option value="{{ $role->name }}" @if($user->hasRole($role->name)) selected @endif>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>

        <label class="block mt-4 font-semibold">Permissions</label>
        <div class="grid grid-cols-2 gap-2 mt-2">

            @foreach($permissions as $perm)
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                        @if($user->hasPermissionTo($perm->name)) checked @endif>
                    {{ ucfirst($perm->name) }}
                </label>
            @endforeach

        </div>

        <button class="px-4 py-2 mt-4 text-white bg-blue-600 rounded">Mettre à jour</button>

    </form>

</div>
@endsection
