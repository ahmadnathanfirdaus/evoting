<?php

namespace App\Livewire\Tokens;

use App\Models\Election;
use App\Models\Token;
use Livewire\Component;
use Livewire\WithPagination;

class TokenManager extends Component
{
    use WithPagination;

    public Election $election;
    public $tokenCount = 10;
    public $showUsed = false;

    protected $rules = [
        'tokenCount' => 'required|integer|min:1|max:1000',
    ];

    public function mount(Election $election)
    {
        $this->election = $election;
    }

    public function generateTokens()
    {
        $this->validate();

        Token::generateTokens($this->election->id, $this->tokenCount);

        $this->dispatch('tokens-generated', count: $this->tokenCount);
        session()->flash('success', "{$this->tokenCount} tokens generated successfully!");
        
        $this->tokenCount = 10; // Reset
    }

    public function deleteToken($tokenId)
    {
        $token = Token::find($tokenId);
        
        if ($token && !$token->is_used && $token->election_id === $this->election->id) {
            $token->delete();
            $this->dispatch('token-deleted');
            session()->flash('success', 'Token deleted successfully!');
        }
    }

    public function toggleShowUsed()
    {
        $this->showUsed = !$this->showUsed;
        $this->resetPage();
    }

    public function render()
    {
        $tokens = $this->election->tokens()
            ->when(!$this->showUsed, function ($query) {
                $query->where('is_used', false);
            })
            ->latest()
            ->paginate(50);

        $stats = [
            'total' => $this->election->tokens()->count(),
            'used' => $this->election->getUsedTokensCount(),
            'unused' => $this->election->getUnusedTokensCount(),
        ];

        return view('livewire.tokens.token-manager', [
            'tokens' => $tokens,
            'stats' => $stats,
        ]);
    }
}
