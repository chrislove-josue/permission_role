@extends('layouts.adminapp')
@section('title','Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <p>Bienvenue {{ auth()->user()->name }}</p>

                <strong>Rôles :</strong> {{ $roles->join(', ') }} <br>
                <strong>Permissions :</strong> {{ $permissions->join(', ') }}

                {{-- Exemples de sections dynamiques selon rôle/permission --}}
                
                @role('super admin|pst group')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section gestion complète du système (rôles, permissions, finances)</p>
                    </div>
                @endrole

                @role('pst sous group|pst local')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section gestion de l’église et des cellules assignées</p>
                    </div>
                @endrole

                @role('leader')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section gestion des membres de votre cellule</p>
                    </div>
                @endrole

                @can('gestion partenariat')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section partenariats</p>
                    </div>
                @endcan

                @can('manage users')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section gestion des utilisateurs</p>
                    </div>
                @endcan

                @can('manage finances')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section gestion des finances</p>
                    </div>
                @endcan

            </div>
        </div>
    </div>
</div>
@endsection
