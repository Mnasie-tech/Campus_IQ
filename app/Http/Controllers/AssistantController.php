<?php

namespace App\Http\Controllers;

use App\Models\AssistantQuestion;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function chat(Request $request)
    {
        $data = $request->validate(['message' => 'required|string']);
        $message = strtolower($data['message']);

        $match = AssistantQuestion::all()->first(function ($entry) use ($message) {
            return str_contains($message, strtolower($entry->category ?? ''));
        });

        $answer = $match?->answer
            ?? "I don't have an exact answer for that yet — try asking about GPA, study materials, announcements, clubs, or lost & found.";

        return response()->json(['answer' => $answer]);
    }
}
