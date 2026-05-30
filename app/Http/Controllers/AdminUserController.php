<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function toggleBan(User $user)
    {
        // Don't let an admin ban themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot ban yourself.');
        }

        $user->is_banned = !$user->is_banned;
        $user->save();

        $status = $user->is_banned ? 'banned' : 'unbanned';
        return back()->with('success', "User {$user->name} has been successfully {$status}.");
    }

    public function togglePremium(User $user)
    {
        $user->is_premium = !$user->is_premium;
        $user->save();

        $status = $user->is_premium ? 'granted Premium status' : 'revoked Premium status';
        return back()->with('success', "User {$user->name} has been successfully {$status}.");
    }
}
