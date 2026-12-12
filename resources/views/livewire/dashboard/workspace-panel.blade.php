<section class="bg-slate-900 border border-slate-800 rounded-lg p-7 space-y-5">
    <div class="flex items-center gap-2 border-b border-slate-800 pb-3">
        <button
            type="button"
            wire:click="setTab('summary')"
            class="px-3 py-1.5 rounded text-sm font-medium cursor-pointer {{ $activeTab === 'summary' ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-300' }}"
        >
            Quick Notes
        </button>
        <button
            type="button"
            wire:click="setTab('checklist')"
            class="px-3 py-1.5 rounded text-sm font-medium cursor-pointer {{ $activeTab === 'checklist' ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-300' }}"
        >
            Shift Tasks
        </button>
    </div>

    @if ($activeTab === 'summary')
        <form wire:submit="addNote" class="space-y-3">
            <label for="quick-note" class="block text-sm font-medium text-slate-300">
                Add shift note
            </label>
            <div class="flex gap-2">
                <input
                    id="quick-note"
                    type="text"
                    wire:model="note"
                    placeholder="Type a note..."
                    class="flex-1 px-3.5 py-2 rounded bg-slate-950 border border-slate-700 text-sm text-slate-200 focus:outline-none focus:border-emerald-500"
                />
                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm cursor-pointer"
                >
                    Save
                </button>
            </div>
        </form>

        <ul class="space-y-2 text-sm text-slate-300">
            @forelse ($notes as $item)
                <li class="px-3 py-2 rounded bg-slate-950 border border-slate-800">{{ $item }}</li>
            @empty
                <li class="text-slate-500">No notes added yet.</li>
            @endforelse
        </ul>
    @else
        <div class="text-sm text-slate-400 space-y-1">
            <p>• Verify active zone before entering meter readings.</p>
            <p>• Check pending bills and receipts for the day.</p>
        </div>
    @endif
</section>