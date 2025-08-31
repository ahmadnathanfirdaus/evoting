<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'election_id',
        'name',
        'description',
        'photo',
        'order_number',
    ];

    // Relationships
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function votes()
    {
        return $this->belongsToMany(Vote::class, 'vote_candidates');
    }

    // Helper methods
    public function getTotalVotes()
    {
        return $this->votes()->count();
    }

    public function getVotePercentage()
    {
        $totalVotes = $this->election->getTotalVotesCount();
        if ($totalVotes === 0) return 0;

        return round(($this->getTotalVotes() / $totalVotes) * 100, 2);
    }
}
