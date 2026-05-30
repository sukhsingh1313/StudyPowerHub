<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('subscription.index');
    }

    public function upgrade(Request $request)
    {
        $user = auth()->user();
        $user->plan_type = 'premium';
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Congratulations! You are now a Premium user.');
    }
}
