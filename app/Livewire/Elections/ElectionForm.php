<?php

namespace App\Livewire\Elections;

use App\Models\Election;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ElectionForm extends Component
{
    public $election;
    public $name = '';
    public $description = '';
    public $start_date = '';
    public $end_date = '';
    public $max_candidates_per_vote = 1;
    public $status = 'draft';

    public $isEditing = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_date' => 'required|date|after:now',
        'end_date' => 'required|date|after:start_date',
        'max_candidates_per_vote' => 'required|integer|min:1|max:20',
        'status' => 'required|in:draft,active,ended',
    ];

    public function mount($election = null)
    {
        if ($election) {
            $this->election = $election;
            $this->isEditing = true;
            $this->name = $election->name;
            $this->description = $election->description;
            $this->start_date = $election->start_date->format('Y-m-d\TH:i');
            $this->end_date = $election->end_date->format('Y-m-d\TH:i');
            $this->max_candidates_per_vote = $election->max_candidates_per_vote;
            $this->status = $election->status;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'max_candidates_per_vote' => $this->max_candidates_per_vote,
            'status' => $this->status,
        ];

        if ($this->isEditing) {
            // Tidak bisa edit jika election sudah aktif atau selesai
            if ($this->election->status !== 'draft') {
                session()->flash('error', 'Cannot edit election that is not in draft status.');
                return;
            }
            
            $this->election->update($data);
            session()->flash('success', 'Election updated successfully!');
        } else {
            $data['created_by'] = Auth::id();
            $election = Election::create($data);
            session()->flash('success', 'Election created successfully!');
            return redirect()->route('elections.show', $election);
        }
    }

    public function render()
    {
        return view('livewire.elections.election-form');
    }
}
