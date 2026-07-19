<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index()
    {
        return Club::orderBy('name')->get();
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $club = Club::create($request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'meeting_day' => 'required|string',
            'contact' => 'required|string',
        ]));

        return response()->json($club, 201);
    }

    public function update(Request $request, Club $club)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $club->update($request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'category' => 'sometimes|string',
            'meeting_day' => 'sometimes|string',
            'contact' => 'sometimes|string',
        ]));

        return $club;
    }

    public function destroy(Request $request, Club $club)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $club->delete();

        return response()->noContent();
    }
}
