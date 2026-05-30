<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Note;
use App\Models\StudyGroup;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_notes' => Note::count(),
            'total_groups' => StudyGroup::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentNotes = Note::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentNotes'));
    }

    public function broadcast(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $users = User::all();
        \Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\AdminBroadcastNotification($request->message));

        return back()->with('success', 'Notification broadcasted successfully to all users!');
    }
}
