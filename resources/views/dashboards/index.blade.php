@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <p>Bienvenue {{ auth()->user()->name }}</p>

                <strong>Rôle :</strong> {{ $roles->join(', ') }} <br>
                <strong>Permissions :</strong> {{ $permissions->join(', ') }}

                {{-- Section media --}}
                @can('media')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Media</p>
                    </div>
                @endcan

                {{-- Section accueil --}}
                @can('accueil')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Accueil</p>
                    </div>
                @endcan

                {{-- Section chorale --}}
                @can('chorale')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Chorale</p>
                    </div>
                @endcan

                {{-- Section rhapsodie --}}
                @can('rhapsodie')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Rhapsodie</p>
                    </div>
                @endcan

                {{-- Section gestion partenariat --}}
                @can('gestion partenariat')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                      @include('dashboards.components.gestion_partenariat.index')
                    </div>
                @endcan

                {{-- Section Membres --}}
                @can('manage members')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Membres</p>
                    </div>
                @endcan

                {{-- Section gestion des utilisateurs --}}
                @can('manage users')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Gestion des utilisateurs</p>
                    </div>
                @endcan

                {{-- Section finances --}}
                @can('manage finances')
                    <div class="mt-4 p-4 bg-gray-100 rounded">
                        <p>Section Gestion des finances</p>
                    </div>
                @endcan

            </div>
        </div>
    </div>
</div>
@endsection
