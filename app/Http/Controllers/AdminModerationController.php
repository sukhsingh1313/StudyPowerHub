<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\StudyGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminModerationController extends Controller
{
    public function notesIndex()
    {
        $notes = Note::with('user', 'likes', 'comments')->latest()->paginate(20);
        return view('admin.notes', compact('notes'));
    }

    public function destroyNote(Note $note)
    {
        // Delete the associated file from storage
        if (Storage::disk('public')->exists($note->file_path)) {
            Storage::disk('public')->delete($note->file_path);
        }

        // Delete the note record
        $note->delete();

        return back()->with('success', 'Note has been successfully deleted.');
    }

    public function groupsIndex()
    {
        $groups = StudyGroup::with('admin', 'messages')->latest()->paginate(20);
        return view('admin.groups', compact('groups'));
    }

    public function destroyGroup(StudyGroup $group)
    {
        // StudyGroup relationships (messages, members) should cascade delete in the database or via model events.
        $group->delete();

        return back()->with('success', 'Study Group has been successfully deleted.');
    }
}
