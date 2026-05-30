<?php

namespace App\Http\Controllers;

use App\Models\Bounty;
use App\Models\Note;
use Illuminate\Http\Request;

class BountyController extends Controller
{
    public function index()
    {
        $bounties = Bounty::with(['user', 'fulfilledByNote'])->latest()->get();
        return view('bounties.index', compact('bounties'));
    }

    public function create()
    {
        return view('bounties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $user = auth()->user();

        Bounty::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'open'
        ]);

        return redirect()->route('bounties.index')->with('success', 'Bounty posted successfully!');
    }

    public function resolve(Request $request, Bounty $bounty)
    {
        if ($bounty->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'note_id' => 'required|exists:notes,id'
        ]);

        $note = Note::findOrFail($request->note_id);

        if ($bounty->status !== 'open') {
            return back()->with('error', 'This bounty is no longer open.');
        }

        $bounty->status = 'fulfilled';
        $bounty->fulfilled_by_note_id = $note->id;
        $bounty->save();

        $uploader = $note->user;

        return redirect()->route('bounties.index')->with('success', 'Bounty resolved! Thanks to ' . $uploader->name);
    }
}
