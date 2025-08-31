<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Election;

class VotePolicy
{
    public function viewResults(User $user, $electionId)
    {
        $election = Election::findOrFail($electionId);
        
        // Superadmin can view all results
        if ($user->isSuperadmin()) {
            return true;
        }
        
        // Election admin can view results for their elections
        if ($user->isElectionAdmin($electionId)) {
            return true;
        }
        
        return false;
    }
}
