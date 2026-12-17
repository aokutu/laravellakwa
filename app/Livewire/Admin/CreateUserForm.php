<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CreateUserForm extends Component
{
    public string $username = '';
    public string $password = '';

    /** @var array<int, string> */
    public array $rights = [];

    public ?string $lastCreatedJson = null;

    public function submit(): void
    {
        $validated = $this->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:6'],
            'rights' => ['nullable', 'array'],
            'rights.*' => ['string', 'max:100'],
        ]);

        $accessRights = !empty($validated['rights'])
            ? implode(', ', $validated['rights'])
            : 'NONE';

        $now = now();
        $id = DB::table('users')->insertGetId([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'accessrights' => $accessRights,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $payload = [
            'id' => $id,
            'username' => $validated['username'],
            'accessrights' => $accessRights,
            'status' => 'active',
            'created_at' => $now->toIso8601String(),
        ];

        $this->lastCreatedJson = json_encode($payload, JSON_PRETTY_PRINT);

        // Push JSON data to browser/Alpine listeners without reloading
        $this->dispatch('admin-user-created', user: $payload, json: json_encode($payload));

        $this->reset(['username', 'password', 'rights']);
    }

    public function render()
    {
        return view('livewire.admin.create-user-form');
    }
}