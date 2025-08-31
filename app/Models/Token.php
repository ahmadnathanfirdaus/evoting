<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Token extends Model
{
    protected $fillable = [
        'election_id',
        'token_code',
        'is_used',
        'used_at',
        'voter_info',
    ];

    protected function casts(): array
    {
        return [
            'is_used' => 'boolean',
            'used_at' => 'datetime',
        ];
    }

    // Relationships
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function vote()
    {
        return $this->hasOne(Vote::class);
    }

    // Static methods
    public static function generateTokens($electionId, $count)
    {
        $tokens = [];
        for ($i = 0; $i < $count; $i++) {
            $tokens[] = [
                'election_id' => $electionId,
                'token_code' => self::generateUniqueCode(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return self::insert($tokens);
    }

    public static function generateUniqueCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (self::where('token_code', $code)->exists());

        return $code;
    }

    // Helper methods
    public function markAsUsed($voterInfo = null)
    {
        $this->update([
            'is_used' => true,
            'used_at' => now(),
            'voter_info' => $voterInfo,
        ]);
    }
}
