<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = [
        'election_id',
        'token_id',
        'voted_at',
    ];

    protected function casts(): array
    {
        return [
            'voted_at' => 'datetime',
        ];
    }

    // Relationships
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function token()
    {
        return $this->belongsTo(Token::class);
    }

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'vote_candidates');
    }

    // Helper methods
    public function getCandidateNames()
    {
        return $this->candidates->pluck('name')->implode(', ');
    }
}
