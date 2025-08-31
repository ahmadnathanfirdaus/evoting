<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Token;
use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class VoteController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display all votes (superadmin only).
     */
    public function allVotes()
    {
        $votes = Vote::with(['election', 'candidate'])
            ->latest()
            ->paginate(50);

        return view('votes.all', compact('votes'));
    }

    public function showVotingPage($electionId)
    {
        $election = Election::with('candidates')->findOrFail($electionId);

        // Check if election is active
        if ($election->status !== 'active') {
            return redirect()->back()->with('error', 'Pemilihan tidak aktif');
        }

        return view('votes.index', compact('election'));
    }

    public function verifyToken(Request $request, $electionId)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $election = Election::findOrFail($electionId);

        // Check if election is active
        if ($election->status !== 'active') {
            return response()->json(['success' => false, 'error' => 'Pemilihan tidak aktif'], 400);
        }

        // Verify token
        $token = Token::where('token_code', $request->token)
                     ->where('election_id', $electionId)
                     ->where('is_used', false)
                     ->first();

        if (!$token) {
            return response()->json(['success' => false, 'error' => 'Token tidak valid atau sudah digunakan'], 400);
        }

        return response()->json(['success' => true, 'message' => 'Token valid']);
    }

    public function submitVote(Request $request, $electionId)
    {
        $request->validate([
            'token' => 'required|string',
            'candidates' => 'required|array|min:1',
        ]);

        $election = Election::findOrFail($electionId);

        // Check if election is active
        if ($election->status !== 'active') {
            return response()->json(['error' => 'Pemilihan tidak aktif'], 400);
        }

        // Verify token
        $token = Token::where('token_code', $request->token)
                     ->where('election_id', $electionId)
                     ->where('is_used', false)
                     ->first();

        if (!$token) {
            return response()->json(['error' => 'Token tidak valid atau sudah digunakan'], 400);
        }

        // Check candidate count - must be exact
        if (count($request->candidates) !== $election->max_candidates_per_vote) {
            return response()->json(['error' => "Anda harus memilih tepat {$election->max_candidates_per_vote} kandidat"], 400);
        }

        // Verify all candidates belong to this election
        $candidateIds = collect($request->candidates);
        $validCandidates = Candidate::where('election_id', $electionId)
                                  ->whereIn('id', $candidateIds)
                                  ->count();

        if ($validCandidates !== $candidateIds->count()) {
            return response()->json(['error' => 'Ada kandidat yang tidak valid'], 400);
        }

        DB::transaction(function () use ($token, $candidateIds, $electionId) {
            // Create vote record
            $vote = Vote::create([
                'token_id' => $token->id,
                'election_id' => $electionId,
                'voted_at' => now(),
            ]);

            // Attach candidates to vote
            $vote->candidates()->attach($candidateIds);

            // Mark token as used
            $token->markAsUsed();
        });

        return response()->json(['success' => 'Suara berhasil disimpan']);
    }

    public function results($electionId)
    {
        $this->authorize('viewResults', [Vote::class, $electionId]);

        $election = Election::with(['candidates.votes'])->findOrFail($electionId);

        // Get vote counts for each candidate
        $results = $election->candidates->map(function ($candidate) {
            return [
                'candidate' => $candidate,
                'vote_count' => $candidate->votes()->count(),
            ];
        })->sortByDesc('vote_count');

        $totalVotes = Vote::where('election_id', $electionId)->count();
        $totalTokens = Token::where('election_id', $electionId)->count();
        $usedTokens = Token::where('election_id', $electionId)->where('is_used', true)->count();

        return view('votes.results', compact('election', 'results', 'totalVotes', 'totalTokens', 'usedTokens'));
    }

    public function report($electionId)
    {
        $this->authorize('viewResults', [Vote::class, $electionId]);

        $election = Election::with(['candidates', 'votes.token'])->findOrFail($electionId);

        $votes = Vote::where('election_id', $electionId)
                    ->with(['candidates', 'token'])
                    ->orderBy('voted_at', 'desc')
                    ->get();

        return view('votes.report', compact('election', 'votes'));
    }
}
