<?php

namespace App\Http\Controllers;

use App\Models\LostFound;
use Illuminate\Http\Request;

class LostFoundController extends Controller
{
    public function index(Request $request)
    {
        $query = LostFound::with('reporter')->latest();

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        return $query->paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:lost,found',
            'category' => 'required|string',
            'location' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('lost-found', 'public');
        }

        $item = LostFound::create([
            ...$data,
            'status' => 'open',
            'posted_by' => $request->user()->id,
        ]);

        return response()->json($item, 201);
    }

    public function updateStatus(Request $request, LostFound $lostFound)
    {
        $data = $request->validate(['status' => 'required|in:open,resolved']);
        $lostFound->update($data);

        return $lostFound;
    }
}
