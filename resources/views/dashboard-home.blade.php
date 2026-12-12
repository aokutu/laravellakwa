<x-layouts.app title="Dashboard - Water Billing System">
    <div
        id="load-area"
        wire:ignore.self
        class="bg-white border border-sky-200/80 rounded-xl p-6 lg:p-8 shadow-xs min-h-[360px]"
    >
        <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
            Workspace Container
        </p>
        <h1 class="mt-1 text-xl font-bold text-sky-950">
            Dashboard
        </h1>
        <p class="mt-2 text-sm text-sky-900/70">
            Active Zone:
            <span class="font-semibold text-sky-700">
                {{ $activeZone ? $activeZone->number . ' - ' . $activeZone->zone : 'None selected' }}
            </span>
        </p>
    </div>
</x-layouts.app>