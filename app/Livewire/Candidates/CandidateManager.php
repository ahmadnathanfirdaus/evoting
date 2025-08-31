<?php

namespace App\Livewire\Candidates;

use App\Models\Election;
use App\Models\Candidate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class CandidateManager extends Component
{
    use WithFileUploads;

    public Election $election;
    public $candidates;
    
    // Form fields
    public $name = '';
    public $description = '';
    public $photo;
    public $order_number;
    
    // Edit mode
    public $editingCandidateId = null;
    public $showForm = false;
    
    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'order_number' => 'nullable|integer|min:0',
    ];

    public function mount(Election $election)
    {
        $this->election = $election;
        $this->loadCandidates();
    }

    public function loadCandidates()
    {
        $this->candidates = $this->election->candidates()
            ->orderBy('order_number')
            ->get();
    }

    public function showCreateForm()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->order_number = $this->candidates->max('order_number') + 1;
    }

    public function editCandidate($candidateId)
    {
        $candidate = Candidate::find($candidateId);
        if ($candidate) {
            $this->editingCandidateId = $candidateId;
            $this->name = $candidate->name;
            $this->description = $candidate->description;
            $this->order_number = $candidate->order_number;
            $this->showForm = true;
        }
    }

    public function saveCandidate()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'order_number' => $this->order_number ?: ($this->candidates->max('order_number') + 1),
        ];

        if ($this->photo) {
            $data['photo'] = $this->photo->store('candidates', 'public');
        }

        if ($this->editingCandidateId) {
            $candidate = Candidate::find($this->editingCandidateId);
            
            // Delete old photo if new one uploaded
            if ($this->photo && $candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
            
            $candidate->update($data);
            session()->flash('success', 'Candidate updated successfully!');
        } else {
            $data['election_id'] = $this->election->id;
            Candidate::create($data);
            session()->flash('success', 'Candidate created successfully!');
        }

        $this->resetForm();
        $this->loadCandidates();
    }

    public function deleteCandidate($candidateId)
    {
        $candidate = Candidate::find($candidateId);
        
        if ($candidate && !$candidate->votes()->exists()) {
            if ($candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $candidate->delete();
            session()->flash('success', 'Candidate deleted successfully!');
            $this->loadCandidates();
        } else {
            session()->flash('error', 'Cannot delete candidate with existing votes.');
        }
    }

    public function cancelForm()
    {
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->photo = null;
        $this->order_number = null;
        $this->editingCandidateId = null;
        $this->showForm = false;
    }

    public function render()
    {
        return view('livewire.candidates.candidate-manager');
    }
}
