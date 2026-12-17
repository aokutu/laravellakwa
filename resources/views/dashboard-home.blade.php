<x-layouts.app title="Dashboard - Water Billing System">
    @php
        $currentPath = trim(request()->path(), '/');
    @endphp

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

        @if ($section === 'overview' && is_null($page))
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Zones</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($zonesCount) }}</p>
                </div>

                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Customers</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($totalCustomers) }}</p>
                </div>

                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Meters</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($totalMeters) }}</p>
                </div>

                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Daily Revenue</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($dailyRevenue, 2) }}</p>
                </div>

                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Weekly Revenue</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($weeklyRevenue, 2) }}</p>
                </div>

                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Monthly Revenue</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($monthlyRevenue, 2) }}</p>
                </div>

                <div class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Yearly Revenue</p>
                    <p class="mt-1 text-2xl font-bold text-sky-950 tabular-nums">{{ number_format($yearlyRevenue, 2) }}</p>
                </div>
            </div>


            @elseif ($section === 'admin' && $page === 'users')
    <div class="mt-6 rounded-xl border border-sky-200/80 bg-white shadow-xs overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sky-200/80 bg-sky-50/50 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-sky-950">System Users</h2>
                <p class="text-xs text-sky-900/70">Registered accounts and access rights</p>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="rounded-full border border-sky-200 bg-white px-3 py-1 text-xs font-semibold text-sky-700 tabular-nums">
                    {{ $adminUsers->count() }} {{ \Illuminate\Support\Str::plural('User', $adminUsers->count()) }}
                </span>
                <button
                    type="button"
                    onclick="document.getElementById('add-user-dialog').showModal()"
                    class="rounded-lg bg-sky-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-2xs transition-colors hover:bg-sky-800 cursor-pointer"
                >
                    + Add User
                </button>
            </div>
        </div>

        @if (session('status'))
            <div class="border-b border-sky-200/70 bg-sky-50 px-5 py-2.5 text-xs font-medium text-sky-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="border-b border-rose-200 bg-rose-50 px-5 py-2.5 text-xs font-medium text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-200/70 text-left text-sm">
                <thead class="bg-sky-50/70 text-xs font-semibold uppercase tracking-wider text-sky-800">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Username</th>
                        <th scope="col" class="px-5 py-3.5">Access Rights</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 bg-white text-sky-950">
                    @forelse ($adminUsers as $user)
                        <tr class="transition-colors hover:bg-sky-50/50">
                            <td class="px-5 py-3.5 font-medium text-sky-950">
                                {{ $user->username }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-800 capitalize">
                                    {{ $user->accessrights }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        class="rounded-lg border border-sky-300 bg-white px-3 py-1.5 text-xs font-semibold text-sky-800 shadow-2xs transition-colors hover:bg-sky-50 cursor-pointer"
                                    >
                                        Reset
                                    </button>
                                  <tbody class="divide-y divide-sky-100 bg-white text-sky-950">
    @forelse ($adminUsers as $user)
        <tr wire:key="user-row-{{ $user->id }}" class="transition-colors hover:bg-sky-50/50">
            <td class="px-5 py-3.5 font-medium text-sky-950">
                {{ $user->username }}
            </td>
            <td class="px-5 py-3.5">
                <span class="inline-flex items-center rounded-md border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-800 capitalize">
                    {{ $user->accessrights }}
                </span>
            </td>
            <td class="px-5 py-3.5 text-right">
                <div class="inline-flex items-center justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-lg border border-sky-300 bg-white px-3 py-1.5 text-xs font-semibold text-sky-800 shadow-2xs transition-colors hover:bg-sky-50 cursor-pointer"
                    >
                        Reset
                    </button>
                    <livewire:admin.delete-user-button
                        :userId="$user->id"
                        :username="$user->username"
                        :key="'delete-user-' . $user->id"
                    />
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="3" class="px-5 py-8 text-center text-sm text-sky-900/60">
                No users found in the database.
            </td>
        </tr>
    @endforelse
</tbody>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-sm text-sky-900/60">
                                No users found in the database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <dialog
        id="add-user-dialog"
        class="m-auto w-full max-w-md rounded-xl border border-sky-200 bg-white p-0 text-sky-950 shadow-xl backdrop:bg-slate-900/40"
    >
    <!--  /method="POST" action="{{ url('/admin/users') }}" -->

        <form   wire:submit="save"  class="p-6 space-y-4">
            @csrf
            <div class="flex items-center justify-between border-b border-sky-100 pb-3">
                <h3 class="text-base font-bold text-sky-950">Add New User</h3>
                <button
                    type="button"
                    onclick="document.getElementById('add-user-dialog').close()"
                    class="text-xs font-semibold text-sky-700 hover:text-sky-950 cursor-pointer"
                >
                    Close
                </button>
            </div>

            <div>
                <label for="new-username" class="block text-xs font-semibold uppercase tracking-wider text-sky-800">
                    Username
                </label>
                <input
                    id="new-username"
                    name="username"
                    type="text"
                    required
                    value="{{ old('username') }}"
                    class="mt-1 w-full rounded-lg border border-sky-200 px-3 py-2 text-sm text-sky-950 focus:border-sky-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="new-password" class="block text-xs font-semibold uppercase tracking-wider text-sky-800">
                    Password
                </label>
                <input
                    id="new-password"
                    name="password"
                    type="password"
                    required
                    class="mt-1 w-full rounded-lg border border-sky-200 px-3 py-2 text-sm text-sky-950 focus:border-sky-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="new-accessrights" class="block text-xs font-semibold uppercase tracking-wider text-sky-800">
                    Access Rights
                </label>
               @php
    $permissionModules = [
        'ADMINISTRATOR MODULE' => [
            'USERS ADMIN', 'COMPANY ADMIN', 'ZONE ADMIN', 'BACKUP DATABASE',
            'AUDIT TRAIL', 'MULTI EDIT', 'ARCHIVE',
        ],
        'SMS/EMAILS MODULE' => [
            'POST SMS-EMAILS', 'SEND SMS-EMAILS', 'EDIT CONTACTS',
            'DELETE SMS-EMAILS', 'UPLOAD CONTACTS',
        ],
        'BILLING MODULE' => [
            'BILLING', 'VIEW BILLS', 'DELETE BILLS', 'EDIT BILLS', 'UPLOAD BILLS',
        ],
        'ACCOUNTS MODULE' => [
            'VIEW SLIPS', 'ADD SLIPS', 'DELETE SLIPS', 'EDIT SLIPS',
            'UPLOAD SLIPS', 'PAYMENT CODES',
        ],
        'RECEIPT MODULE' => [
            'VIEW RECEIPTS', 'ADD RECEIPTS', 'REVERSE RECEIPTS',
        ],
        'REPORTS MODULE' => [
            'VIEW REPORTS', 'GRAPH SUMMARY',
        ],
        'REGISTRY MODULE' => [
            'ACCOUNTS REG', 'EDIT ACCOUNT', 'UPDATE STATUS', 'DELETE ACCOUNT',
            'NEW CONNECTION', 'ACCOUNT TRANSFER', 'ACCOUNTS TRAIL', 'UPLOAD ACCOUNTS',
        ],
        'METER REGISTRY MODULE' => [
            'METER REG', 'NEW METER', 'EDIT METER', 'DELETE METER', 'PRODUCTION METER',
        ],
        'GEO MAPPING MODULE' => [
            'UPDATE COORDINATES', 'GENERATE MAP',
        ],
        'INVENTORY MODULE' => [
            'INVENTORY REG', 'DELETE ITEM', 'RESTOCK ITEM', 'UNSTOCK ITEM',
            'REQUISITION', 'GATE PASS', 'L.P.O',
        ],
    ];
@endphp

<div>
    <span class="block text-xs font-semibold uppercase tracking-wider text-sky-800 mb-2">
        Access Rights
    </span>

    <div class="max-h-72 overflow-y-auto space-y-3 rounded-lg border border-sky-200 p-3 bg-sky-50/30">
        @foreach ($permissionModules as $moduleName => $moduleRights)
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-900 bg-sky-100/80 px-2.5 py-1 rounded">
                    {{ $moduleName }}
                </p>
                <div class="mt-1.5 grid grid-cols-1 sm:grid-cols-2 gap-1.5 px-1">
                    @foreach ($moduleRights as $right)
                        <label class="inline-flex items-center gap-2 text-xs text-sky-950 cursor-pointer">
                            <input
                                type="checkbox"
                                name="rights[]"
                                value="{{ $right }}"
                                @checked(in_array($right, old('rights', []), true))
                                class="rounded border-sky-300 text-sky-700 focus:ring-sky-500"
                            >
                            <span>{{ $right }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button
                    type="button"
                    onclick="document.getElementById('add-user-dialog').close()"
                    class="rounded-lg border border-sky-200 bg-white px-4 py-2 text-xs font-semibold text-sky-800 hover:bg-sky-50 cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="rounded-lg bg-sky-700 px-4 py-2 text-xs font-semibold text-white hover:bg-sky-800 cursor-pointer"
                >
                    Save User
                </button>
            </div>
        </form>
    </dialog>
@endif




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