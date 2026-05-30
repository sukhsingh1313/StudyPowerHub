<?php

use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FollowController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/contact', 'pages.contact')->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/study/save', [DashboardController::class, 'saveStudyTime'])->name('study.save');

    Route::get('/bounties', [\App\Http\Controllers\BountyController::class, 'index'])->name('bounties.index');
    Route::get('/bounties/create', [\App\Http\Controllers\BountyController::class, 'create'])->name('bounties.create');
    Route::post('/bounties', [\App\Http\Controllers\BountyController::class, 'store'])->name('bounties.store');
    Route::post('/bounties/{bounty}/resolve', [\App\Http\Controllers\BountyController::class, 'resolve'])->name('bounties.resolve');

    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/{user}/follow', [FollowController::class, 'toggle'])->name('profile.follow');

    Route::post('/notifications/mark-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');

    // AI Assistant
    Route::get('/ai-assistant', [AiAssistantController::class, 'index'])->name('ai.assistant.index');
    Route::get('/ai-assistant/ask', function () { return redirect()->route('ai.assistant.index'); });
    Route::post('/ai-assistant/ask', [AiAssistantController::class, 'ask'])->name('ai.assistant.ask');

    // Notes
    Route::resource('notes', \App\Http\Controllers\NoteController::class);
    Route::get('/notes/{note}/download', [\App\Http\Controllers\NoteController::class, 'download'])->name('notes.download');
    Route::post('/notes/{note}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('notes.comments.store');
    Route::post('/notes/{note}/like', [\App\Http\Controllers\LikeController::class, 'toggle'])->name('notes.like');
    Route::post('/notes/{note}/bookmark', [\App\Http\Controllers\BookmarkController::class, 'toggle'])->name('notes.bookmark');
    Route::post('/api/notes/{note}/flashcards', [\App\Http\Controllers\AiAssistantController::class, 'generateFlashcards']);

    // Subscription
    Route::get('/subscription', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscription.index');
    Route::post('/subscription/upgrade', [\App\Http\Controllers\SubscriptionController::class, 'upgrade'])->name('subscription.upgrade');

    // Attendance Tracker (Deprecated / Replaced by Leaderboard)
    // Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    // Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    // Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');
    // Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

    // Study Groups
    Route::get('/groups', [\App\Http\Controllers\StudyGroupController::class, 'index'])->name('groups.index');
    Route::post('/groups', [\App\Http\Controllers\StudyGroupController::class, 'store'])->name('groups.store');

    // Study Group Chat
    Route::get('/groups/{group}/chat', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/api/groups/{group}/messages', [ChatController::class, 'getMessages']);
    Route::post('/api/groups/{group}/messages', [ChatController::class, 'store']);
    Route::delete('/api/messages/{message}', [ChatController::class, 'destroy']);

    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/stats', [App\Http\Controllers\DashboardController::class, 'stats']);

    // Admin Panel
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
        Route::post('/broadcast', [App\Http\Controllers\AdminController::class, 'broadcast'])->name('admin.broadcast');
        Route::get('/users', [\App\Http\Controllers\AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/users/{user}/toggle-ban', [\App\Http\Controllers\AdminUserController::class, 'toggleBan'])->name('admin.users.toggle_ban');
        Route::post('/users/{user}/toggle-premium', [\App\Http\Controllers\AdminUserController::class, 'togglePremium'])->name('admin.users.toggle_premium');
        
        // Moderation
        Route::get('/notes', [\App\Http\Controllers\AdminModerationController::class, 'notesIndex'])->name('admin.notes.index');
        Route::delete('/notes/{note}', [\App\Http\Controllers\AdminModerationController::class, 'destroyNote'])->name('admin.notes.destroy');
        Route::get('/groups', [\App\Http\Controllers\AdminModerationController::class, 'groupsIndex'])->name('admin.groups.index');
        Route::delete('/groups/{group}', [\App\Http\Controllers\AdminModerationController::class, 'destroyGroup'])->name('admin.groups.destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
