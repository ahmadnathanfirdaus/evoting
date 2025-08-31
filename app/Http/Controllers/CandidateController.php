<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function index(Election $election)
    {
        $this->authorizeElectionAdmin($election);
        
        $candidates = $election->candidates()
            ->orderBy('order_number')
            ->get();

        return view('candidates.index', compact('election', 'candidates'));
    }

    public function create(Election $election)
    {
        $this->authorizeElectionAdmin($election);
        
        return view('candidates.create', compact('election'));
    }

    public function store(Request $request, Election $election)
    {
        $this->authorizeElectionAdmin($election);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'order_number' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('candidates', 'public');
        }

        $validated['election_id'] = $election->id;
        
        if (!isset($validated['order_number'])) {
            $validated['order_number'] = $election->candidates()->max('order_number') + 1;
        }

        Candidate::create($validated);

        return redirect()->route('elections.candidates.index', $election)
            ->with('success', 'Candidate created successfully!');
    }

    public function show(Election $election, Candidate $candidate)
    {
        $this->authorizeElectionAdmin($election);
        
        return view('candidates.show', compact('election', 'candidate'));
    }

    public function edit(Election $election, Candidate $candidate)
    {
        $this->authorizeElectionAdmin($election);
        
        return view('candidates.edit', compact('election', 'candidate'));
    }

    public function update(Request $request, Election $election, Candidate $candidate)
    {
        $this->authorizeElectionAdmin($election);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'order_number' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $validated['photo'] = $request->file('photo')->store('candidates', 'public');
        }

        $candidate->update($validated);

        return redirect()->route('elections.candidates.index', $election)
            ->with('success', 'Candidate updated successfully!');
    }

    public function destroy(Election $election, Candidate $candidate)
    {
        $this->authorizeElectionAdmin($election);

        // Check if candidate has votes
        if ($candidate->votes()->exists()) {
            return redirect()->route('elections.candidates.index', $election)
                ->with('error', 'Cannot delete candidate with existing votes.');
        }

        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }

        $candidate->delete();

        return redirect()->route('elections.candidates.index', $election)
            ->with('success', 'Candidate deleted successfully!');
    }

    private function authorizeElectionAdmin(Election $election)
    {
        $user = Auth::user();
        
        if (!$user->isSuperadmin() && !$user->isElectionAdmin($election->id)) {
            abort(403, 'Unauthorized access to this election.');
        }
    }
}
