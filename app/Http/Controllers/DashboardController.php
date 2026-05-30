<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = [
            'total_notes' => $user->notes()->count(),
            'unread_messages' => $user->messages()->count(),
        ];

        // Get notes from users that this user follows
        $followingIds = $user->following()->pluck('user_id');
        $feedNotes = \App\Models\Note::whereIn('user_id', $followingIds)
                                     ->where('is_public', true)
                                     ->with(['user', 'likes', 'comments'])
                                     ->latest()
                                     ->take(5)
                                     ->get();

        $attendances = $user->attendances()->get();
        
        return view('dashboard', compact('stats', 'feedNotes', 'attendances'));
    }

    public function stats()
    {
        $user = auth()->user();
        $attendance = $user->attendances()->first();
        $percentage = $attendance && $attendance->total_classes > 0 
            ? round(($attendance->attended / $attendance->total_classes) * 100) 
            : 0;

        return response()->json([
            'notes_count' => $user->notes()->count(),
            'attendance_percentage' => $percentage,
            'messages_count' => $user->messages()->count()
        ]);
    }

    public function saveStudyTime(Request $request)
    {
        $request->validate([
            'minutes' => 'required|integer|min:1'
        ]);

        $user = auth()->user();
        $user->total_study_minutes += $request->minutes;
        $user->save();

        return response()->json(['success' => true, 'total_study_minutes' => $user->total_study_minutes]);
    }
}
