<x-layouts.app title="Dashboard - Water Billing System">
    @php
        $currentPath = trim(request()->path(), '/');
    @endphp

    <!-- Target Area for Dynamic / Livewire / JSON Content -->
    <div
        id="load-area"
        class="w-full min-h-[70vh] bg-white border border-sky-200/80 rounded-xl p-6 lg:p-8 shadow-xs"
    >
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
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

            <div class="inline-flex shrink-0 items-center gap-2 self-start rounded-lg border border-sky-200/80 bg-sky-50/70 px-3.5 py-2 text-xs font-medium text-sky-950">
                <span class="uppercase tracking-wider text-sky-600 font-semibold">Live Clock</span>
                <span id="live-datetime" class="font-mono text-sm font-semibold text-sky-900">
                    Loading date &amp; time...
                </span>
            </div>
        </div>

        <!-- Dashboard Metrics Row -->
   <!-- Dashboard Metrics Row -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Zones
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($zonesCount) }}
                </p>
            </div>

            <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Customers
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($totalCustomers) }}
                </p>
            </div>

            <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Meters
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($totalMeters) }}
                </p>
            </div>
            <br>

         <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Daily Revenue
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($dailyRevenue, 2) }}
                </p>
            </div>

            <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Weekly Revenue
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($weeklyRevenue, 2) }}
                </p>
            </div>


            <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Monthly Revenue
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($monthlyRevenue, 2) }}
                </p>
            </div>


            <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">
                    Total Yearly Revenue
                </p>
                <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">
                    {{ number_format($yearlyRevenue, 2) }}
                </p>
            </div>




        </div> 


    

    <script>
        (function () {
            const el = document.getElementById('live-datetime');
            if (!el) return;

            function updateClock() {
                const now = new Date();
                el.textContent = now.toLocaleString(undefined, {
                    weekday: 'short',
                    year: 'numeric',
                    month: 'short',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                });
            }

            updateClock();
            setInterval(updateClock, 1000);
        })();
    </script>
</x-layouts.app>