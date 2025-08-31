<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'max_candidates_per_vote',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function admins()
    {
        return $this->belongsToMany(User::class, 'election_admins')->withTimestamps();
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function tokens()
    {
        return $this->hasMany(Token::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // Helper methods
    public function isActive()
    {
        return $this->status === 'active' &&
               now()->between($this->start_date, $this->end_date);
    }

    public function hasEnded()
    {
        return $this->status === 'ended' || now()->gt($this->end_date);
    }

    public function getTotalVotesCount()
    {
        return $this->votes()->count();
    }

    public function getUsedTokensCount()
    {
        return $this->tokens()->where('is_used', true)->count();
    }

    public function getUnusedTokensCount()
    {
        return $this->tokens()->where('is_used', false)->count();
    }
}
