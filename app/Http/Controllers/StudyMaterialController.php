<?php

namespace App\Http\Controllers;

use App\Models\StudyMaterial;
use Illuminate\Http\Request;

class StudyMaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = StudyMaterial::with('uploader')->latest();

        if (! $request->user()->isAdmin()) {
            $query->where(function ($q) use ($request) {
                $q->where('approved', true)->orWhere('uploaded_by', $request->user()->id);
            });
        }

        if ($course = $request->query('course')) {
            $query->where('course_name', 'like', "%{$course}%");
        }
        if ($department = $request->query('department')) {
            $query->where('department', $department);
        }

        return $query->paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_name' => 'required|string',
            'department' => 'required|string',
            'year' => 'required|integer|min:1|max:6',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:20480',
        ]);

        $path = $request->file('file')->store('materials', 'public');

        $material = StudyMaterial::create([
            ...collect($data)->except('file')->toArray(),
            'file_path' => $path,
            'uploaded_by' => $request->user()->id,
            'approved' => false,
        ]);

        return response()->json($material, 201);
    }

    public function download(StudyMaterial $material)
    {
        abort_unless($material->approved, 403, 'This material is pending approval.');

        return response()->download(storage_path("app/public/{$material->file_path}"));
    }

    public function approve(Request $request, StudyMaterial $material)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $material->update(['approved' => (bool) $request->input('approved', true)]);

        return $material;
    }

    public function destroy(Request $request, StudyMaterial $material)
    {
        abort_unless($request->user()->isAdmin() || $material->uploaded_by === $request->user()->id, 403);
        $material->delete();

        return response()->noContent();
    }
}
