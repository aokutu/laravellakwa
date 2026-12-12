<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class WorkspacePanel extends Component
{
    public string $activeTab = 'summary';
    public string $note = '';
    public array $notes = [];

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function addNote(): void
    {
        $trimmed = trim($this->note);
        if ($trimmed === '') {
            return;
        }

        $this->notes[] = $trimmed;
        $this->note = '';
    }

    public function render()
    {
        return view('livewire.dashboard.workspace-panel');
    }
}