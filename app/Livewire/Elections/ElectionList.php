<?php

namespace App\Livewire\Elections;

use App\Models\Election;
use Livewire\Component;
use Livewire\WithPagination;

class ElectionList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function deleteElection($electionId)
    {
        $election = Election::find($electionId);
        
        if ($election && $election->status === 'draft' && !$election->votes()->exists()) {
            $election->delete();
            $this->dispatch('election-deleted', $election->name);
        }
    }

    public function render()
    {
        $elections = Election::with(['creator', 'admins'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.elections.election-list', [
            'elections' => $elections
        ]);
    }
}
