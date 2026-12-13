<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="mb-4">
                <h1 class="text-base font-semibold text-slate-900">Users</h1>
                <p class="text-xs text-slate-500">Usernames and access rights</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Access Rights</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $user->username }}</td>
                                <td class="px-4 py-3">{{ $user->accessrights }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-4 text-center text-slate-500">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>