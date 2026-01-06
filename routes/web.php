<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route with role-based access
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Superadmin routes
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
    // Profile management
    Route::get('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'destroy'])->name('profile.destroy');

    // Client management
    Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class);

    // Event management
    Route::resource('events', \App\Http\Controllers\Admin\EventController::class);
    Route::get('events/{event}/template', [\App\Http\Controllers\Admin\EventController::class, 'downloadTemplate'])->name('events.template');
    Route::get('events/{event}/participants', [\App\Http\Controllers\Admin\ParticipantController::class, 'index'])->name('events.participants.index');

    // Manual registration control
    Route::post('events/{event}/toggle-registration', [\App\Http\Controllers\Admin\EventController::class, 'toggleRegistration'])->name('events.toggle-registration');

    // Superadmin guest registration access
    Route::get('events/{event}/register', [\App\Http\Controllers\Admin\EventController::class, 'showRegistration'])->name('events.register');
    Route::post('events/{event}/register', [\App\Http\Controllers\Admin\EventController::class, 'storeRegistration'])->name('events.register.store');

    // Check-in history routes
    Route::get('events/{event}/checkins', [\App\Http\Controllers\Admin\CheckinHistoryController::class, 'index'])
        ->name('checkins.index');
    Route::get('events/{event}/checkins/export', [\App\Http\Controllers\Admin\CheckinHistoryController::class, 'export'])
        ->name('checkins.export');

    // User management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

// Client routes
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    // Profile management
    Route::get('profile', [\App\Http\Controllers\Client\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [\App\Http\Controllers\Client\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [\App\Http\Controllers\Client\ProfileController::class, 'destroy'])->name('profile.destroy');

    // Event management
    Route::resource('events', \App\Http\Controllers\Client\EventController::class);

    // Participant management
    Route::get('events/{event}/participants', [\App\Http\Controllers\Client\ParticipantController::class, 'index'])
        ->name('events.participants.index');
    Route::post('events/{event}/participants', [\App\Http\Controllers\Client\ParticipantController::class, 'store'])
        ->name('events.participants.store');
    Route::get('events/{event}/participants/{participant}/edit', [\App\Http\Controllers\Client\ParticipantController::class, 'edit'])
        ->name('events.participants.edit');
    Route::put('events/{event}/participants/{participant}', [\App\Http\Controllers\Client\ParticipantController::class, 'update'])
        ->name('events.participants.update');
    Route::delete('events/{event}/participants/{participant}', [\App\Http\Controllers\Client\ParticipantController::class, 'destroy'])
        ->name('events.participants.destroy');
    Route::post('events/{event}/participants/upload', [\App\Http\Controllers\Client\ParticipantController::class, 'upload'])
        ->name('events.participants.upload');
    Route::get('events/{event}/participants/preview', [\App\Http\Controllers\Client\ParticipantController::class, 'preview'])
        ->name('events.participants.preview');
    Route::post('events/{event}/participants/generate', [\App\Http\Controllers\Client\ParticipantController::class, 'generate'])
        ->name('events.participants.generate');
    Route::post('events/{event}/participants/send-invites', [\App\Http\Controllers\Client\ParticipantController::class, 'sendInvites'])
        ->name('events.participants.sendInvites');
    Route::get('events/{event}/participants/template', [\App\Http\Controllers\Client\ParticipantController::class, 'downloadTemplate'])
        ->name('events.participants.template');

    // Team management routes
    Route::get('events/{event}/teams', [\App\Http\Controllers\Client\TeamManagementController::class, 'index'])
        ->name('teams.index');
    Route::post('events/{event}/teams/auto-distribute', [\App\Http\Controllers\Client\TeamManagementController::class, 'autoDistribute'])
        ->name('teams.auto-distribute');
    Route::post('events/{event}/teams/assign', [\App\Http\Controllers\Client\TeamManagementController::class, 'assignToGroup'])
        ->name('teams.assign');
    Route::post('events/{event}/teams/remove', [\App\Http\Controllers\Client\TeamManagementController::class, 'removeFromGroup'])
        ->name('teams.remove');
    Route::post('events/{event}/teams/clear', [\App\Http\Controllers\Client\TeamManagementController::class, 'clearAll'])
        ->name('teams.clear');

    // Competition management routes
    Route::get('events/{event}/competitions', [\App\Http\Controllers\Client\CompetitionController::class, 'index'])
        ->name('competitions.index');
    Route::get('events/{event}/competitions/create', [\App\Http\Controllers\Client\CompetitionController::class, 'create'])
        ->name('competitions.create');
    Route::post('events/{event}/competitions', [\App\Http\Controllers\Client\CompetitionController::class, 'store'])
        ->name('competitions.store');
    Route::get('events/{event}/competitions/{competition}', [\App\Http\Controllers\Client\CompetitionController::class, 'show'])
        ->name('competitions.show');
    Route::get('events/{event}/competitions/{competition}/edit', [\App\Http\Controllers\Client\CompetitionController::class, 'edit'])
        ->name('competitions.edit');
    Route::put('events/{event}/competitions/{competition}', [\App\Http\Controllers\Client\CompetitionController::class, 'update'])
        ->name('competitions.update');
    Route::delete('events/{event}/competitions/{competition}', [\App\Http\Controllers\Client\CompetitionController::class, 'destroy'])
        ->name('competitions.destroy');
    Route::post('events/{event}/competitions/{competition}/toggle-publish', [\App\Http\Controllers\Client\CompetitionController::class, 'togglePublish'])
        ->name('competitions.toggle-publish');
    Route::post('events/{event}/competitions/{competition}/scores', [\App\Http\Controllers\Client\CompetitionController::class, 'addScore'])
        ->name('competitions.scores.add');
    Route::put('events/{event}/competitions/{competition}/scores/{score}', [\App\Http\Controllers\Client\CompetitionController::class, 'updateScore'])
        ->name('competitions.scores.update');
    Route::delete('events/{event}/competitions/{competition}/scores/{score}', [\App\Http\Controllers\Client\CompetitionController::class, 'deleteScore'])
        ->name('competitions.scores.delete');

    // Bracket management routes
    Route::get('events/{event}/competitions/{competition}/brackets/create', [\App\Http\Controllers\Client\BracketController::class, 'create'])
        ->name('brackets.create');
    Route::post('events/{event}/competitions/{competition}/brackets', [\App\Http\Controllers\Client\BracketController::class, 'store'])
        ->name('brackets.store');
    Route::get('events/{event}/competitions/{competition}/brackets/{bracket}', [\App\Http\Controllers\Client\BracketController::class, 'show'])
        ->name('brackets.show');
    Route::delete('events/{event}/competitions/{competition}/brackets/{bracket}', [\App\Http\Controllers\Client\BracketController::class, 'destroy'])
        ->name('brackets.destroy');
    Route::post('events/{event}/competitions/{competition}/brackets/{bracket}/toggle-publish', [\App\Http\Controllers\Client\BracketController::class, 'togglePublish'])
        ->name('brackets.toggle-publish');
    Route::get('events/{event}/competitions/{competition}/brackets/{bracket}/seeding', [\App\Http\Controllers\Client\BracketController::class, 'seeding'])
        ->name('brackets.seeding');
    Route::post('events/{event}/competitions/{competition}/brackets/{bracket}/seeding', [\App\Http\Controllers\Client\BracketController::class, 'updateSeeding'])
        ->name('brackets.update-seeding');
    Route::post('events/{event}/competitions/{competition}/brackets/{bracket}/reset', [\App\Http\Controllers\Client\BracketController::class, 'reset'])
        ->name('brackets.reset');
    Route::post('events/{event}/competitions/{competition}/brackets/{bracket}/regenerate', [\App\Http\Controllers\Client\BracketController::class, 'regenerate'])
        ->name('brackets.regenerate');
    Route::get('events/{event}/competitions/{competition}/brackets/{bracket}/export/pdf', [\App\Http\Controllers\Client\BracketController::class, 'exportPdf'])
        ->name('brackets.export-pdf');
    Route::get('events/{event}/competitions/{competition}/brackets/{bracket}/export/png', [\App\Http\Controllers\Client\BracketController::class, 'exportPng'])
        ->name('brackets.export-png');

    // Match management routes
    Route::post('events/{event}/competitions/{competition}/brackets/{bracket}/matches/{match}/result', [\App\Http\Controllers\Client\MatchController::class, 'updateResult'])
        ->name('matches.update-result');
    Route::post('events/{event}/competitions/{competition}/brackets/{bracket}/matches/swap', [\App\Http\Controllers\Client\MatchController::class, 'swapParticipants'])
        ->name('matches.swap-participants');

    // Check-in history routes
    Route::get('events/{event}/checkins', [\App\Http\Controllers\Client\CheckinHistoryController::class, 'index'])
        ->name('checkins.index');
    Route::get('events/{event}/checkins/export', [\App\Http\Controllers\Client\CheckinHistoryController::class, 'export'])
        ->name('checkins.export');
});

// Public registration routes (no auth required)
Route::prefix('register')->name('register.')->group(function () {
    Route::get('{event:slug}', [\App\Http\Controllers\RegistrationController::class, 'show'])
        ->name('show');
    Route::post('{event:slug}', [\App\Http\Controllers\RegistrationController::class, 'store'])
        ->name('store');
    Route::post('{event:slug}/roster-data', [\App\Http\Controllers\RegistrationController::class, 'getRosterData'])
        ->name('roster-data');
});

// Public leaderboard routes (no auth required)
Route::prefix('leaderboard')->name('leaderboard.')->group(function () {
    Route::get('{event:slug}', [\App\Http\Controllers\LeaderboardController::class, 'index'])
        ->name('index');
    Route::get('{event:slug}/{competition}', [\App\Http\Controllers\LeaderboardController::class, 'show'])
        ->name('show');
});

// Public bracket routes (no auth required)
Route::get('/bracket/{eventSlug}/{competitionId}/{bracketId}', [\App\Http\Controllers\PublicBracketController::class, 'show'])
    ->name('public.bracket.show');

// Ticket routes
Route::get('/ticket/{token}', [\App\Http\Controllers\TicketController::class, 'show'])
    ->name('ticket.show');
Route::get('/ticket/{token}/download', [\App\Http\Controllers\TicketController::class, 'download'])
    ->name('ticket.download');
Route::post('/ticket/{token}/resend', [\App\Http\Controllers\TicketController::class, 'resend'])
    ->name('ticket.resend');

// Scanner routes (for superadmin and client)
Route::middleware(['auth', 'role:superadmin,client'])->prefix('scanner')->name('scanner.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ScannerController::class, 'index'])->name('index');
    Route::post('/scan', [\App\Http\Controllers\ScannerController::class, 'scan'])->name('scan');
    Route::get('/stats', [\App\Http\Controllers\ScannerController::class, 'stats'])->name('stats');
});

require __DIR__.'/auth.php';
