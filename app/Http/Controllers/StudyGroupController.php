<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use Illuminate\Http\Request;

class StudyGroupController extends Controller
{
    public function index()
    {
        // Fetch all study groups
        $groups = StudyGroup::with('admin')->latest()->get();
        return view('groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $group = StudyGroup::create([
            'name' => $request->name,
            'description' => $request->description,
            'admin_id' => auth()->id(),
        ]);

        return redirect()->route('chat.show', $group->id)->with('success', 'Study Group created successfully!');
    }
}
