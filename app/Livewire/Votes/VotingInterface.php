<?php

namespace App\Livewire\Votes;

use Livewire\Component;
use App\Models\Election;
use App\Models\Token;
use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Support\Facades\DB;

class VotingInterface extends Component
{
    public Election $election;
    public $token = '';
    public $selectedCandidates = [];
    public $isTokenVerified = false;
    public $tokenMessage = '';
    public $tokenMessageType = '';
    public $hasVoted = false;
    
    public function mount(Election $election)
    {
        $this->election = $election;
    }
    
    public function verifyToken()
    {
        $this->resetErrorBag();
        
        if (empty($this->token)) {
            $this->tokenMessage = 'Token tidak boleh kosong';
            $this->tokenMessageType = 'error';
            return;
        }
        
        // Check if token exists and is valid
        $tokenRecord = Token::where('token', $this->token)
                           ->where('election_id', $this->election->id)
                           ->where('is_used', false)
                           ->first();
        
        if (!$tokenRecord) {
            $this->tokenMessage = 'Token tidak valid atau sudah digunakan';
            $this->tokenMessageType = 'error';
            return;
        }
        
        // Check if election is active
        if ($this->election->status !== 'active') {
            $this->tokenMessage = 'Pemilihan tidak aktif';
            $this->tokenMessageType = 'error';
            return;
        }
        
        $this->isTokenVerified = true;
        $this->tokenMessage = 'Token valid! Silakan pilih kandidat Anda';
        $this->tokenMessageType = 'success';
    }
    
    public function toggleCandidate($candidateId)
    {
        if (!$this->isTokenVerified) {
            return;
        }
        
        if (in_array($candidateId, $this->selectedCandidates)) {
            // Remove candidate
            $this->selectedCandidates = array_filter($this->selectedCandidates, function($id) use ($candidateId) {
                return $id != $candidateId;
            });
        } else {
            // Add candidate (check limit)
            if (count($this->selectedCandidates) >= $this->election->max_candidates) {
                session()->flash('error', "Anda hanya dapat memilih maksimal {$this->election->max_candidates} kandidat");
                return;
            }
            $this->selectedCandidates[] = $candidateId;
        }
        
        // Reset array keys
        $this->selectedCandidates = array_values($this->selectedCandidates);
    }
    
    public function submitVote()
    {
        if (!$this->isTokenVerified) {
            session()->flash('error', 'Silakan verifikasi token terlebih dahulu');
            return;
        }
        
        if (empty($this->selectedCandidates)) {
            session()->flash('error', 'Silakan pilih minimal 1 kandidat');
            return;
        }
        
        // Verify token again before submitting
        $tokenRecord = Token::where('token', $this->token)
                           ->where('election_id', $this->election->id)
                           ->where('is_used', false)
                           ->first();
        
        if (!$tokenRecord) {
            session()->flash('error', 'Token tidak valid atau sudah digunakan');
            return;
        }
        
        // Verify all candidates belong to this election
        $validCandidates = Candidate::where('election_id', $this->election->id)
                                  ->whereIn('id', $this->selectedCandidates)
                                  ->count();
        
        if ($validCandidates !== count($this->selectedCandidates)) {
            session()->flash('error', 'Ada kandidat yang tidak valid');
            return;
        }
        
        try {
            DB::transaction(function () use ($tokenRecord) {
                // Create vote record
                $vote = Vote::create([
                    'token_id' => $tokenRecord->id,
                    'election_id' => $this->election->id,
                    'voted_at' => now(),
                ]);
                
                // Attach candidates to vote
                $vote->candidates()->attach($this->selectedCandidates);
                
                // Mark token as used
                $tokenRecord->markAsUsed();
            });
            
            $this->hasVoted = true;
            session()->flash('success', 'Suara Anda telah berhasil disimpan!');
            
            // Reset form
            $this->reset(['token', 'selectedCandidates', 'isTokenVerified', 'tokenMessage']);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat menyimpan suara: ' . $e->getMessage());
        }
    }
    
    public function render()
    {
        return view('livewire.votes.voting-interface', [
            'candidates' => $this->election->candidates()->orderBy('order_number')->get()
        ]);
    }
}
