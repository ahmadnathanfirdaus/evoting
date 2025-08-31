<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ElectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperadmin()) {
            // Superadmin can see all elections
            $elections = Election::with(['creator', 'admins'])
                ->latest()
                ->paginate(10);
        } else {
            // Admin can only see elections they are assigned to
            $elections = $user->adminElections()
                ->with(['creator', 'admins'])
                ->latest()
                ->paginate(10);
        }

        return view('elections.index', compact('elections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('elections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'max_candidates_per_vote' => 'required|integer|min:1|max:20',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'draft';

        $election = Election::create($validated);

        return redirect()->route('elections.show', $election)
            ->with('success', 'Election created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Election $election)
    {
        $election->load(['creator', 'admins', 'candidates', 'tokens', 'votes']);

        return view('elections.show', compact('election'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Election $election)
    {
        // Tidak bisa edit jika election sudah aktif atau selesai
        if ($election->status !== 'draft') {
            return redirect()->route('elections.show', $election)
                ->with('error', 'Cannot edit election that is not in draft status.');
        }

        return view('elections.edit', compact('election'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Election $election)
    {
        // Tidak bisa update jika election sudah aktif atau selesai
        if ($election->status !== 'draft') {
            return redirect()->route('elections.show', $election)
                ->with('error', 'Cannot edit election that is not in draft status.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'max_candidates_per_vote' => 'required|integer|min:1|max:20',
            'status' => ['required', Rule::in(['draft', 'active', 'ended'])],
        ]);

        $election->update($validated);

        return redirect()->route('elections.show', $election)
            ->with('success', 'Election updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Election $election)
    {
        // Hanya bisa delete jika masih draft dan belum ada votes
        if ($election->status !== 'draft' || $election->votes()->exists()) {
            return redirect()->route('elections.index')
                ->with('error', 'Cannot delete election that has votes or is not in draft status.');
        }

        $election->delete();

        return redirect()->route('elections.index')
            ->with('success', 'Election deleted successfully!');
    }

    /**
     * Show elections managed by current admin user
     */
    public function myElections()
    {
        $user = Auth::user();
        $elections = $user->adminElections()
            ->with(['creator', 'candidates', 'votes'])
            ->latest()
            ->paginate(10);

        return view('elections.my-elections', compact('elections'));
    }

    /**
     * Show election overview for admin
     */
    public function overview(Election $election)
    {
        // Check if user is admin of this election
        if (!Auth::user()->isElectionAdmin($election->id) && !Auth::user()->isSuperadmin()) {
            abort(403, 'Unauthorized access to this election.');
        }

        $election->load(['candidates', 'tokens', 'votes.candidates']);

        $stats = [
            'total_candidates' => $election->candidates()->count(),
            'total_tokens' => $election->tokens()->count(),
            'used_tokens' => $election->getUsedTokensCount(),
            'unused_tokens' => $election->getUnusedTokensCount(),
            'total_votes' => $election->getTotalVotesCount(),
        ];

        return view('elections.overview', compact('election', 'stats'));
    }
}
