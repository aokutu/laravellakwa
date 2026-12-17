<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DeleteUserButton extends Component
{
    public int $userId;
    public string $username;

    public function deleteUser(): void
    {
        $deleted = DB::table('users')
            ->where('id', $this->userId)
            ->delete();

        if ($deleted === 0) {
            return;
        }

        $payload = [
            'id' => $this->userId,
            'username' => $this->username,
            'deleted' => true,
        ];

        $this->dispatch('user-deleted', user: $payload, json: json_encode($payload));
    }

    public function render()
    {
        return <<<'BLADE'
            <button
                type="button"
                wire:click="deleteUser"
                wire:confirm="Delete user {{ $username }}?"
                wire:loading.attr="disabled"
                wire:target="deleteUser"
                class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 shadow-2xs transition-colors hover:bg-rose-100 cursor-pointer disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="deleteUser">Delete</span>
                <span wire:loading wire:target="deleteUser">Deleting...</span>
            </button>
        BLADE;
    }
}