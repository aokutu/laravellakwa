<div class="min-h-screen bg-gradient-to-br from-sky-950 via-sky-900 to-slate-900 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80">
        <!-- Left Utility Panel -->
        <div class="md:col-span-5 bg-sky-900 text-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-sky-800/90 px-3 py-1 text-xs font-medium text-sky-200 ring-1 ring-inset ring-sky-700">
                    Billing &amp; Zone Portal
                </span>
                <h1 class="mt-4 text-2xl font-bold tracking-tight text-white">
                    Water Billing System
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-sky-100/90">
                    Sign in with your staff account and choose the active zone before managing meters, bills, or collections.
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-sky-800 text-xs text-sky-200/80 space-y-1">
                <p class="font-medium text-white">Session Scope</p>
                <p>Your chosen zone is stored for this session after sign-in.</p>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="md:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">Staff Sign In</h2>
                <p class="mt-1 text-sm text-slate-500">Enter your username, password, and zone.</p>
            </div>

            @if ($errorMessage)
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ $errorMessage }}
                </div>
            @endif

            <form wire:submit="authenticate" class="space-y-5">
                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Username
                    </label>
                    <input
                        id="username"
                        type="text"
                        wire:model="username"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="e.g. haddassah"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:bg-white focus:border-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-700/15"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ show: false }">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700">
                            Password
                        </label>
                        <button
                            type="button"
                            @click="show = !show"
                            class="text-xs font-semibold text-sky-700 hover:text-sky-900 focus:outline-none cursor-pointer"
                        >
                            <span x-show="!show">Show</span>
                            <span x-show="show" x-cloak>Hide</span>
                        </button>
                    </div>
                    <input
                        id="password"
                        :type="show ? 'text' : 'password'"
                        wire:model="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:bg-white focus:border-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-700/15"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="zoneId" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Operating Zone
                    </label>
                    <select
                        id="zoneId"
                        wire:model="zoneId"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:border-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-700/15"
                    >
                        <option value="">-- Select a zone --</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}">
                                Zone {{ $zone->number }} — {{ $zone->zone }}
                            </option>
                        @endforeach
                    </select>
                    @error('zoneId')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full rounded-xl bg-sky-800 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-sky-900/15 transition hover:bg-sky-900 focus:outline-none focus:ring-4 focus:ring-sky-700/25 disabled:opacity-60 cursor-pointer"
                >
                    <span wire:loading.remove wire:target="authenticate">Sign In to System</span>
                    <span wire:loading wire:target="authenticate">Signing in...</span>
                </button>
            </form>
        </div>
    </div>
</div>
