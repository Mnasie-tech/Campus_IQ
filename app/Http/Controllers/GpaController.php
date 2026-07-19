<?php

namespace App\Http\Controllers;

use App\Models\GpaCourse;
use App\Models\GpaRecord;
use Illuminate\Http\Request;

class GpaController extends Controller
{
    private const GRADE_POINTS = [
        'A+' => 4.0, 'A' => 4.0, 'A-' => 3.75,
        'B+' => 3.5, 'B' => 3.0, 'B-' => 2.75,
        'C+' => 2.5, 'C' => 2.0, 'C-' => 1.75,
        'D' => 1.0, 'F' => 0.0,
    ];

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'courses' => 'required|array|min:1',
            'courses.*.course_name' => 'required|string',
            'courses.*.credit' => 'required|numeric|min:1',
            'courses.*.grade' => 'required|string|in:' . implode(',', array_keys(self::GRADE_POINTS)),
        ]);

        $totalCredits = 0;
        $totalPoints = 0;

        foreach ($data['courses'] as $course) {
            $gradePoint = self::GRADE_POINTS[$course['grade']];
            $totalCredits += $course['credit'];
            $totalPoints += $course['credit'] * $gradePoint;
        }

        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;

        return response()->json(['gpa' => $gpa, 'total_credits' => $totalCredits]);
    }

    public function predict(Request $request)
    {
        $data = $request->validate([
            'current_cgpa' => 'required|numeric|min:0|max:4',
            'completed_credits' => 'required|numeric|min:0',
            'target_cgpa' => 'required|numeric|min:0|max:4',
            'semester_credits' => 'required|numeric|min:1',
        ]);

        $totalCreditsAfter = $data['completed_credits'] + $data['semester_credits'];
        $requiredPoints = $data['target_cgpa'] * $totalCreditsAfter - $data['current_cgpa'] * $data['completed_credits'];
        $requiredGpa = round($requiredPoints / $data['semester_credits'], 2);

        return response()->json([
            'required_gpa' => $requiredGpa,
            'feasible' => $requiredGpa <= 4.0,
        ]);
    }

    public function storeRecord(Request $request)
    {
        $data = $request->validate([
            'semester' => 'required|string',
            'academic_year' => 'required|string',
            'gpa' => 'required|numeric|min:0|max:4',
            'courses' => 'required|array|min:1',
            'courses.*.course_name' => 'required|string',
            'courses.*.credit' => 'required|numeric|min:1',
            'courses.*.grade' => 'required|string',
        ]);

        $record = GpaRecord::create([
            'user_id' => $request->user()->id,
            'semester' => $data['semester'],
            'academic_year' => $data['academic_year'],
            'gpa' => $data['gpa'],
        ]);

        foreach ($data['courses'] as $course) {
            $record->courses()->create([
                'course_name' => $course['course_name'],
                'credit' => $course['credit'],
                'grade' => $course['grade'],
                'grade_point' => self::GRADE_POINTS[$course['grade']] ?? 0,
            ]);
        }

        return response()->json($record->load('courses'), 201);
    }

    public function records(Request $request)
    {
        return $request->user()->gpaRecords()->with('courses')->latest()->get();
    }
}
