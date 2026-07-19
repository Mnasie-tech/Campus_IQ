<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->schedules()->orderBy('day')->orderBy('start_time')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_name' => 'required|string|max:255',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'location' => 'nullable|string',
        ]);

        $schedule = $request->user()->schedules()->create($data);

        return response()->json($schedule, 201);
    }

    public function destroy(Request $request, Schedule $schedule)
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);
        $schedule->delete();

        return response()->noContent();
    }
}
