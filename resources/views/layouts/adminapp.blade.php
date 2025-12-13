<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Kingpush</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

            <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen font-sans bg-gray-100">

    {{-- NAVBAR --}}
    <nav class="text-white bg-blue-600 shadow-md">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <span class="text-xl font-bold">Kingpush</span>
                </div>
                <div class="items-center hidden gap-6 md:flex">
                    @auth
                        <a href="/dashboard" class="hover:underline">Dashboard</a>
                        <a href="/contacts" class="hover:underline">Contacts</a>
                        <a href="/categories" class="hover:underline">Catégories</a>
                        <a href="/messages" class="hover:underline">Messages</a>
                        <a href="/messages/history" class="hover:underline">Historique d'envoie</a>
                         
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="hover:underline">Logout</button>
                        </form>
                    @endauth
                </div>

                {{-- Menu mobile --}}
                <div class="flex items-center md:hidden">
                    <button id="menu-btn" class="focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menu mobile déroulant --}}
        <div id="mobile-menu" class="hidden bg-blue-700 md:hidden">
            @auth
                <a href="/dashboard" class="block px-4 py-2 hover:bg-blue-500">Dashboard</a>
                <a href="/contacts" class="block px-4 py-2 hover:bg-blue-500">Contacts</a>
                <a href="/categories" class="block px-4 py-2 hover:bg-blue-500">Catégories</a>
                <a href="/messages" class="block px-4 py-2 hover:bg-blue-500">Messages</a>
                <a href="/messages/history" class="block px-4 py-2 hover:bg-blue-500">Historique d'envoie</a>
                <li>
    <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 hover:bg-blue-500">
        Gestion des utilisateurs
    </a>
</li>
                <form method="POST" action="/logout" class="px-4 py-2">
                    @csrf
                    <button type="submit" class="w-full text-left hover:bg-blue-500">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-4 sm:p-6 md:p-8">
        @yield('content')
    </main>

    <script>
        // Toggle mobile menu
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
