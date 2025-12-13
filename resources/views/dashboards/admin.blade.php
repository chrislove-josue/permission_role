<x-adminapp-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord Admin Principal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <p>Bienvenue {{ auth()->user()->name }}</p>

                    <strong>Rôle :</strong> {{ $roles->join(', ') }} <br>
                    <strong>Permissions :</strong> {{ $permissions->join(', ') }}

                    {{-- Contenu spécifique au client --}}
                    <div class="mt-4">
                        <p>Vous avez accès aux fonctionnalités réservées aux clients.</p>
                    </div>

                    {{-- Section réservée aux utilisateurs ayant la permission "manage users" --}}
                    @can('manage users')
                        <div class="mt-4 p-4 bg-gray-100 rounded">
                            <p>Section gestion des utilisateurs</p>
                        </div>
                    @endcan

                </div>
            </div>
        </div>
    </div>
</x-adminapp-layout>
