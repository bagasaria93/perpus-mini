<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusMini - @yield('title', 'Dashboard')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('build/assets/app-DCGWhghe.css') }}">
    <script src="{{ asset('build/assets/app-DbPAEefD.js') }}" defer></script>
</head>
<body class="bg-gray-50 antialiased">
    <div x-data="{ sidebarBuka: false }" class="flex min-h-screen">

        @include('components.sidebar')

        <div class="flex-1 flex flex-col min-w-0">

            <header class="bg-white border-b border-gray-100 px-4 lg:px-6 h-14 flex items-center justify-between shrink-0">
                <button @click="sidebarBuka = !sidebarBuka"
                        class="lg:hidden p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="text-sm font-semibold text-blue-700 lg:hidden">PerpusMini</span>

                <div class="flex items-center gap-3 ml-auto">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-gray-700 leading-none">{{ auth()->user()->name }}</p>
                        <span class="inline-block text-xs bg-blue-50 text-blue-600 px-1.5 py-0.5 rounded font-medium mt-0.5">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-5 lg:p-7">
                @include('components.alert')
                @yield('content')
            </main>

        </div>
    </div>
</body>
</html>
