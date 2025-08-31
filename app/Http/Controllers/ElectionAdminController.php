<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\User;
use App\Models\ElectionAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ElectionAdminController extends Controller
{
    /**
     * Display a listing of the admins for an election.
     */
    public function index(Election $election)
    {
        $admins = $election->admins()->paginate(10);
        $availableAdmins = User::where('role', 'admin')
            ->whereNotIn('id', $election->admins->pluck('id'))
            ->get();

        return view('elections.admins.index', compact('election', 'admins', 'availableAdmins'));
    }

    /**
     * Show the form for creating a new admin assignment.
     */
    public function create(Election $election)
    {
        $availableAdmins = User::where('role', 'admin')
            ->whereNotIn('id', $election->admins->pluck('id'))
            ->get();

        return view('elections.admins.create', compact('election', 'availableAdmins'));
    }

    /**
     * Store a newly created admin assignment.
     */
    public function store(Request $request, Election $election)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Check if user is actually an admin
        $user = User::findOrFail($validated['user_id']);
        if ($user->role !== 'admin') {
            return redirect()->back()->with('error', 'User must be an admin to be assigned to an election.');
        }

        // Check if already assigned
        if ($election->admins()->where('user_id', $validated['user_id'])->exists()) {
            return redirect()->back()->with('error', 'Admin is already assigned to this election.');
        }

        ElectionAdmin::create([
            'election_id' => $election->id,
            'user_id' => $validated['user_id'],
        ]);

        return redirect()->route('elections.admins.index', $election)
            ->with('success', 'Admin assigned successfully!');
    }

    /**
     * Remove the specified admin assignment.
     */
    public function destroy(Election $election, $adminId)
    {
        $admin = ElectionAdmin::where('election_id', $election->id)
            ->where('user_id', $adminId)
            ->firstOrFail();

        $admin->delete();

        return redirect()->route('elections.admins.index', $election)
            ->with('success', 'Admin removed successfully!');
    }
}
