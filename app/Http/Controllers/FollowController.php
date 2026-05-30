<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        $follower = auth()->user();

        if ($follower->following()->where('user_id', $user->id)->exists()) {
            $follower->following()->detach($user->id);
            return back()->with('success', 'You have unfollowed ' . $user->name);
        } else {
            $follower->following()->attach($user->id);
            return back()->with('success', 'You are now following ' . $user->name);
        }
    }
}
