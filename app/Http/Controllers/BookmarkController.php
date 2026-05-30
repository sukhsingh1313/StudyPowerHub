<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Note $note)
    {
        $bookmark = $note->bookmarks()->where('user_id', auth()->id())->first();

        if ($bookmark) {
            $bookmark->delete();
            $status = 'removed';
        } else {
            $note->bookmarks()->create([
                'user_id' => auth()->id()
            ]);
            $status = 'added';
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status' => $status
            ]);
        }

        return back();
    }
}
