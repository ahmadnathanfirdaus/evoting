<?php

use App\Http\Controllers\ElectionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ElectionAdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
require __DIR__.'/auth.php';

// Protected routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Superadmin routes
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('elections/create', [ElectionController::class, 'create'])->name('elections.create');
        Route::post('elections', [ElectionController::class, 'store'])->name('elections.store');
        Route::get('elections/{election}/edit', [ElectionController::class, 'edit'])->name('elections.edit');
        Route::put('elections/{election}', [ElectionController::class, 'update'])->name('elections.update');
        Route::patch('elections/{election}', [ElectionController::class, 'update']);
        Route::delete('elections/{election}', [ElectionController::class, 'destroy'])->name('elections.destroy');

        Route::resource('elections.admins', ElectionAdminController::class)
            ->except(['show', 'edit', 'update']);

        // Global tokens and votes view for superadmin
        Route::get('tokens', [TokenController::class, 'allTokens'])->name('tokens.index');
        Route::get('votes', [VoteController::class, 'allVotes'])->name('votes.index');
    });

    // Elections routes (accessible by both superadmin and admin)
    Route::middleware(['role:superadmin,admin'])->group(function () {
        Route::get('elections', [ElectionController::class, 'index'])->name('elections.index');
        Route::get('elections/{election}', [ElectionController::class, 'show'])->name('elections.show');
    });

    // Admin routes (untuk admin melihat election yang mereka kelola)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('my-elections', [ElectionController::class, 'myElections'])
            ->name('elections.my');
        Route::get('elections/{election}/overview', [ElectionController::class, 'overview'])
            ->name('elections.overview');
    });

    // Admin routes (harus admin dari election tersebut)
    Route::middleware(['role:admin,election_admin'])->group(function () {
        Route::resource('elections.candidates', CandidateController::class);
        Route::resource('elections.tokens', TokenController::class)
            ->except(['show', 'edit', 'update']);

        // Additional token routes
        Route::post('elections/{election}/tokens/generate', [TokenController::class, 'generate'])
            ->name('elections.tokens.generate');
        Route::get('elections/{election}/tokens/print', [TokenController::class, 'print'])
            ->name('elections.tokens.print');

        // Reports
        Route::get('elections/{election}/votes/results', [VoteController::class, 'results'])
            ->name('elections.votes.results');
        Route::get('elections/{election}/votes/report', [VoteController::class, 'report'])
            ->name('elections.votes.report');
    });
});

// Public voting routes (tidak perlu login)
Route::get('vote', function () {
    $activeElections = \App\Models\Election::where('status', 'active')->get();
    return view('public.elections', compact('activeElections'));
})->name('vote.index');

Route::get('elections/{election}/vote', [VoteController::class, 'showVotingPage'])
    ->name('elections.vote');
Route::post('elections/{election}/verify-token', [VoteController::class, 'verifyToken'])
    ->name('elections.verify-token');
Route::post('elections/{election}/vote', [VoteController::class, 'submitVote'])
    ->name('elections.vote.submit');
