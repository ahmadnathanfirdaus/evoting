<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TokenController extends Controller
{
    /**
     * Display all tokens (superadmin only).
     */
    public function allTokens()
    {
        $tokens = Token::with(['election'])
            ->latest()
            ->paginate(50);

        return view('tokens.all', compact('tokens'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Election $election)
    {
        $this->authorizeElectionAdmin($election);

        $tokens = $election->tokens()
            ->latest()
            ->paginate(50);

        return view('tokens.index', compact('election', 'tokens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Election $election)
    {
        $this->authorizeElectionAdmin($election);

        $validated = $request->validate([
            'count' => 'required|integer|min:1|max:1000',
        ]);

        Token::generateTokens($election->id, $validated['count']);

        return redirect()->route('elections.tokens.index', $election)
            ->with('success', "{$validated['count']} tokens generated successfully!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Election $election, Token $token)
    {
        $this->authorizeElectionAdmin($election);

        // Tidak bisa hapus token yang sudah digunakan
        if ($token->is_used) {
            return redirect()->route('elections.tokens.index', $election)
                ->with('error', 'Cannot delete used token.');
        }

        $token->delete();

        return redirect()->route('elections.tokens.index', $election)
            ->with('success', 'Token deleted successfully!');
    }

    /**
     * Generate tokens in bulk
     */
    public function generate(Request $request, Election $election)
    {
        $this->authorizeElectionAdmin($election);

        $validated = $request->validate([
            'count' => 'required|integer|min:1|max:1000',
        ]);

        Token::generateTokens($election->id, $validated['count']);

        return response()->json([
            'success' => true,
            'message' => "{$validated['count']} tokens generated successfully!",
            'count' => $validated['count']
        ]);
    }

    /**
     * Print tokens
     */
    public function print(Election $election)
    {
        $this->authorizeElectionAdmin($election);

        $tokens = $election->tokens()
            ->where('is_used', false)
            ->orderBy('token_code')
            ->get();

        return view('tokens.print', compact('election', 'tokens'));
    }

    /**
     * Check if user is authorized to manage this election
     */
    private function authorizeElectionAdmin(Election $election)
    {
        $user = Auth::user();

        if (!$user->isSuperadmin() && !$user->isElectionAdmin($election->id)) {
            abort(403, 'Unauthorized access to this election.');
        }
    }
}
