<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $myNotes = Note::with('user')->where('user_id', auth()->id())->latest()->get();
        
        $publicQuery = Note::with(['user', 'comments.user', 'likes', 'bookmarks'])
                            ->withCount('likes')
                            ->where('is_public', true);
                            
        if ($request->has('search') && $request->search != '') {
            $publicQuery->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
            });
        }
        
        $publicNotes = $publicQuery->orderByDesc('likes_count')->latest()->get();
        
        $savedNotes = Note::whereHas('bookmarks', function($q) {
            $q->where('user_id', auth()->id());
        })->with('user')->latest()->get();
        
        return view('notes.index', compact('myNotes', 'publicNotes', 'savedNotes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,docx|max:10240', 
            'visibility' => 'required|in:private,public',
        ]);

        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('notes', 'public');
        }

        $isPublic = $request->input('visibility') === 'public';

        Note::create([
            'user_id' => auth()->id(),
            'title' => $request->input('title'),
            'subject' => $request->input('subject'),
            'file_path' => $filePath,
            'is_public' => $isPublic,
        ]);

        if ($isPublic) {
            return redirect()->route('notes.index')->with('success', 'Note uploaded successfully!');
        }

        return redirect()->route('notes.index')->with('success', 'Note uploaded successfully!');
    }

    public function download(Note $note)
    {
        if (!$note->file_path || !Storage::disk('public')->exists($note->file_path)) {
            return back()->with('error', 'File not found on the server.');
        }

        // Check if the note is public and user is not the owner
        if ($note->is_public && auth()->check() && $note->user_id !== auth()->id()) {
            $user = auth()->user();
            
            if (!$user->canViewNote()) {
                return redirect()->route('subscription.index')->with('error', 'You have reached your daily limit of 2 free notes. Upgrade to Premium for unlimited access!');
            }

            $user->incrementNoteView();
        }

        $extension = pathinfo($note->file_path, PATHINFO_EXTENSION);
        $downloadName = \Str::slug($note->title) . '.' . $extension;

        return Storage::disk('public')->download($note->file_path, $downloadName);
    }

    public function show(Note $note)
    {
        if (!$note->is_public && $note->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this note.');
        }

        if ($note->is_public && auth()->check() && $note->user_id !== auth()->id()) {
            if (!auth()->user()->canViewNote()) {
                return redirect()->route('subscription.index')->with('error', 'You have reached your daily limit of 2 free notes. Upgrade to Premium for unlimited access!');
            }
        }

        $note->load(['user', 'comments.user', 'likes']);
        return view('notes.show', compact('note'));
    }
}
