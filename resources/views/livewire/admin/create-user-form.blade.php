<div>
    <form wire:submit="submit" class="p-6 space-y-4">
        <div>
            <label class="block text-sm font-medium">Username</label>
            <input type="text" wire:model="username" class="mt-1 block w-full border rounded px-3 py-2" />
            @error('username') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Password</label>
            <input type="password" wire:model="password" class="mt-1 block w-full border rounded px-3 py-2" />
            @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-1">
            <span class="block text-sm font-medium">Rights</span>
            <label class="inline-flex items-center space-x-2 mr-4">
                <input type="checkbox" value="read" wire:model="rights" />
                <span>read</span>
            </label>
            <label class="inline-flex items-center space-x-2 mr-4">
                <input type="checkbox" value="write" wire:model="rights" />
                <span>write</span>
            </label>
            <label class="inline-flex items-center space-x-2">
                <input type="checkbox" value="admin" wire:model="rights" />
                <span>admin</span>
            </label>
            @error('rights') <span class="text-red-600 text-sm block">{{ $message }}</span> @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="px-4 py-2 bg-blue-600 text-white rounded"
        >
            <span wire:loading.remove wire:target="submit">Save User</span>
            <span wire:loading wire:target="submit">Saving...</span>
        </button>
    </form>

    @if ($lastCreatedJson)
        <pre class="mx-6 mb-6 p-3 bg-gray-100 rounded text-xs overflow-x-auto">{{ $lastCreatedJson }}</pre>
    @endif
</div>