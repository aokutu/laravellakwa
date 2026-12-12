<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'Water Billing System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
@php
    $user = auth()->user();
    $zoneId = session('selected_zone_id');
    $zone = $zoneId ? \Illuminate\Support\Facades\DB::table('zones')->where('id', $zoneId)->first() : null;
@endphp

<div class="min-h-screen flex">
    <!-- Left Sidebar (Navy Blue + Sky Blue Accents) -->
    <aside class="w-64 bg-sky-950 text-white border-r border-sky-900 p-4 space-y-2 shrink-0 flex flex-col">
        <div class="pb-3 mb-2 border-b border-sky-800">
            <span class="font-bold text-lg text-sky-300">Water Billing</span>
            <p class="text-xs text-sky-200/80 mt-0.5">
                Zone: <span class="text-white font-medium">{{ $zone ? $zone->number . ' - ' . $zone->zone : 'None' }}</span>
            </p>
        </div>

        <a href="/dashboard" class="block px-3 py-2 rounded-lg bg-sky-600 text-sm font-medium text-white shadow-xs">
            Overview
        </a>

        <!-- Group 1: Clients & Meters -->
        <div>
            <button type="button" data-toggle-sub="#sub-clients" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
                <span>1. Clients &amp; Meters</span>
                <span class="text-xs text-sky-300">+</span>
            </button>
            <div id="sub-clients" class="hidden pl-4 mt-1 space-y-1">
                <a href="/clients" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">View Clients</a>
                <a href="/clients/new" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">New Client</a>
                <a href="/meters" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">Meters Reg</a>
            </div>
        </div>

        <!-- Group 2: Billing & Accounts -->
        <div>
            <button type="button" data-toggle-sub="#sub-billing" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
                <span>2. Billing &amp; Accounts</span>
                <span class="text-xs text-sky-300">+</span>
            </button>
            <div id="sub-billing" class="hidden pl-4 mt-1 space-y-1">
                <a href="/billing/single" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">Single Billing</a>
                <a href="/billing/multi" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">Multi Billing</a>
                <a href="/accounts/receipts" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">Receipts</a>
            </div>
        </div>

        <!-- Group 3: Admin & Reports -->
        <div>
            <button type="button" data-toggle-sub="#sub-admin" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
                <span>3. Admin &amp; Reports</span>
                <span class="text-xs text-sky-300">+</span>
            </button>
            <div id="sub-admin" class="hidden pl-4 mt-1 space-y-1">
                <a href="/admin/users" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">User Admin</a>
                <a href="/admin/zones" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">Zone Admin</a>
                <a href="/reports/graph-summary" class="block px-3 py-1.5 rounded text-sm text-sky-200/80 hover:text-white hover:bg-sky-900/70">Graph Summary</a>
            </div>
        </div>
    </aside>

    <!-- Right Side -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar (White) -->
        <header class="h-14 px-6 bg-white border-b border-sky-100 flex items-center justify-end gap-3 shadow-2xs">
            <span class="text-sm text-sky-950/75">
                User: <strong id="username" class="text-sky-950 font-semibold">{{ $user->username ?? 'Guest' }}</strong>
            </span>
            <form action="/logout" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg text-sm font-medium bg-sky-50 hover:bg-sky-100 text-sky-900 border border-sky-200 cursor-pointer">
                    Logout
                </button>
            </form>
        </header>

        <!-- Main Content -->
        <main id="content" class="p-8 lg:p-10 max-w-7xl w-full space-y-8">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts

<script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.menu-toggle');
        if (!btn) return;
        const target = document.querySelector(btn.getAttribute('data-toggle-sub'));
        if (target) target.classList.toggle('hidden');
    });
</script>
</body>
</html>