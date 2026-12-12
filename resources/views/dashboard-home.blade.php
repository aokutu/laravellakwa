<x-layouts.app title="Dashboard - Water Billing System">
    @php
        $currentPath = trim(request()->path(), '/');
    @endphp

    <!-- Target Area for Dynamic / Livewire / JSON Content -->
    <div
        id="load-area"
        class="bg-white border border-sky-200/80 rounded-xl p-6 lg:p-8 shadow-xs min-h-[340px]"
    >
        <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
            Endpoint: /{{ $currentPath }}
        </p>
        <h1 class="mt-1 text-xl font-bold text-sky-950 capitalize">
            {{ str_replace('-', ' ', $page ?? $section ?? 'Overview') }}
        </h1>
        <p class="mt-2 text-sm text-sky-900/70">
            Active Zone:
            <span class="font-semibold text-sky-700">
                {{ $activeZone ? $activeZone->number . ' - ' . $activeZone->zone : 'None selected' }}
            </span>
        </p>
    </div>
</x-layouts.app>