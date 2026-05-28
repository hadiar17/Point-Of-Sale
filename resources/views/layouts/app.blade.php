<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #2563eb;
            --sidebar-width: 260px;
        }
        body { font-family: 'Inter', sans-serif; }
        .sidebar { width: var(--sidebar-width); min-height: 100vh; }
        .main-content { margin-left: var(--sidebar-width); }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">

<!-- Sidebar -->
<aside class="sidebar fixed top-0 left-0 bg-gray-900 text-white z-50 overflow-y-auto flex flex-col">
    <!-- Logo -->
    <div class="p-4 border-b border-gray-700">
        <h1 class="text-xl font-bold text-white">When Yah Cafe</h1>
        <p class="text-xs text-gray-400 mt-1">{{ auth()->user()->getRoleNames()->first() }}</p>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-1">

        @can('view dashboard')
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            📊 Dashboard
        </a>
        @endcan

        @can('view orders')
        <a href="{{ route('orders.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('orders.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            📋 Orders
            @php
                $pendingCount = \App\Models\Order::whereIn('status', ['pending','confirmed','preparing'])->count();
            @endphp
            @if($pendingCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingCount }}</span>
            @endif
        </a>
        @endcan

        @can('process payments')
        <a href="{{ route('pos.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('pos.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            💳 Kasir / POS
        </a>
        @endcan

        @can('view kitchen')
        <a href="{{ route('kitchen.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('kitchen.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            👨‍🍳 Dapur
        </a>
        @endcan

        @can('view products')
        <div x-data="{ open: {{ request()->routeIs('products.*') || request()->routeIs('categories.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">
                🍽️ Menu
                <svg class="ml-auto w-4 h-4 transition-transform" :class="open && 'rotate-180'" fill="currentColor" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
            </button>
            <div x-show="open" class="ml-4 mt-1 space-y-1">
                <a href="{{ route('products.index') }}" class="block px-3 py-1.5 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-800">
                    Produk
                </a>
                <a href="{{ route('categories.index') }}" class="block px-3 py-1.5 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-800">
                    Kategori
                </a>
            </div>
        </div>
        @endcan

        @can('view tables')
        <a href="{{ route('tables.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('tables.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            🪑 Meja
        </a>
        @endcan

        @can('view reports')
        <a href="{{ route('reports.sales') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            📈 Laporan
        </a>
        @endcan

        @role('admin')
        <a href="{{ route('users.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            👥 Pengguna
        </a>
        <a href="{{ route('settings.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm
                  {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            ⚙️ Pengaturan
        </a>
        @endrole
    </nav>

    <!-- User profile -->
    <div class="p-4 border-t border-gray-700">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left text-sm text-gray-400 hover:text-white px-3 py-2 rounded-lg hover:bg-gray-800">
                🚪 Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Main Content -->
<div class="main-content min-h-screen">
    <!-- Top bar -->
    <header class="bg-white border-b px-6 py-4 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
            @hasSection('breadcrumb')
                <div class="text-sm text-gray-500 mt-0.5">@yield('breadcrumb')</div>
            @endif
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">{{ now()->format('l, d F Y') }}</span>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="px-6 py-4">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                ❌ {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Page Content -->
    <main class="px-6 pb-8">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>