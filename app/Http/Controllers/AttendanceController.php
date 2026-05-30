<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        // Fetch attendances for logged-in user and calculate stats
        $attendances = auth()->user()->attendances()->get()->map(function ($attendance) {
            $total = $attendance->total_classes;
            $attended = $attendance->attended;
            $target = $attendance->target_percentage / 100;

            // Calculate current percentage
            $percentage = $total > 0 ? round(($attended / $total) * 100, 1) : 0;
            $attendance->current_percentage = $percentage;
            
            // Limit progress bar to 100 for UI purposes
            $attendance->progress_bar = min($percentage, 100);
            
            $attendance->is_safe = $percentage >= $attendance->target_percentage;

            if ($total === 0) {
                $attendance->status_message = "No classes recorded yet.";
            } elseif ($attendance->is_safe) {
                // Classes they can miss and still be on target
                $can_miss = max(0, floor(($attended / $target) - $total));
                $attendance->status_message = "You can safely miss {$can_miss} classes.";
            } else {
                // Classes needed to attend consecutively to reach target
                if ($target >= 1) {
                    $attendance->status_message = "Target is 100%. Impossible to reach if missed any.";
                } else {
                    $needed = ceil(($target * $total - $attended) / (1 - $target));
                    $attendance->status_message = "Attend {$needed} more classes to reach target.";
                }
            }

            return $attendance;
        });

        return view('attendance.index', compact('attendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'target_percentage' => 'required|numeric|min:1|max:100',
        ]);

        auth()->user()->attendances()->create([
            'subject' => $request->subject,
            'target_percentage' => $request->target_percentage,
            'total_classes' => 0,
            'attended' => 0,
        ]);

        return back()->with('success', 'Subject added successfully!');
    }

    public function update(Request $request, Attendance $attendance)
    {
        if ($attendance->user_id !== auth()->id()) abort(403);

        $action = $request->input('action');

        if ($action === 'set') {
            $request->validate([
                'total_classes' => 'required|integer|min:0',
                'attended' => 'required|integer|min:0|max:' . $request->input('total_classes')
            ]);
            $attendance->update([
                'total_classes' => $request->total_classes,
                'attended' => $request->attended
            ]);
        } elseif ($action === 'attended') {
            $attendance->increment('total_classes');
            $attendance->increment('attended');
        } elseif ($action === 'missed') {
            $attendance->increment('total_classes');
        } elseif ($action === 'reset') {
            $attendance->update(['total_classes' => 0, 'attended' => 0]);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'attendance' => $attendance]);
        }

        return back();
    }
    
    public function destroy(Attendance $attendance)
    {
        if ($attendance->user_id === auth()->id()) {
            $attendance->delete();
        }
        return back()->with('success', 'Subject deleted.');
    }
}
