<?php

namespace App\Http\Controllers;

use App\Models\DiscussionAnswer;
use App\Models\DiscussionQuestion;
use App\Models\DiscussionVote;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DiscussionController extends Controller
{
    protected function attachReactions(Collection $items, string $type, int $userId): Collection
    {
        $ids = $items->pluck('id')->all();
        if (empty($ids)) {
            return $items;
        }

        $rows = DiscussionVote::where('votable_type', $type)
            ->whereIn('votable_id', $ids)
            ->with('user:id,name')
            ->get();

        $grouped = [];
        $mine = [];
        foreach ($rows as $row) {
            $grouped[$row->votable_id] ??= [];
            $grouped[$row->votable_id][$row->emoji] ??= ['count' => 0, 'users' => []];
            $grouped[$row->votable_id][$row->emoji]['count']++;
            $grouped[$row->votable_id][$row->emoji]['users'][] = $row->user->name ?? 'Unknown';
            if ($row->user_id === $userId) {
                $mine[$row->votable_id] = $row->emoji;
            }
        }

        return $items->map(function ($item) use ($grouped, $mine) {
            $item->reactions = $grouped[$item->id] ?? [];
            $item->my_reaction = $mine[$item->id] ?? null;
            return $item;
        });
    }

    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $messages = DiscussionQuestion::with(['user', 'answers.user', 'answers.replyTo.user'])
            ->oldest()
            ->get();

        $messages = $this->attachReactions($messages, 'question', $userId);

        $messages->each(function ($m) use ($userId) {
            $m->setRelation('answers', $this->attachReactions($m->answers, 'answer', $userId));
        });

        return $messages;
    }

    public function store(Request $request)
    {
        $data = $request->validate(['body' => 'required|string|max:2000']);

        $message = DiscussionQuestion::create([
            'body' => $data['body'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json($message->load('user'), 201);
    }

    public function destroy(Request $request, DiscussionQuestion $question)
    {
        abort_unless($request->user()->isAdmin() || $question->user_id === $request->user()->id, 403);
        $question->delete();
        return response()->noContent();
    }

    public function storeAnswer(Request $request, DiscussionQuestion $question)
    {
        $data = $request->validate([
            'body' => 'required|string|max:2000',
            'reply_to_id' => 'nullable|integer|exists:discussion_answers,id',
        ]);

        if (!empty($data['reply_to_id'])) {
            $target = DiscussionAnswer::find($data['reply_to_id']);
            abort_unless($target && $target->question_id === $question->id, 422, 'Invalid reply target.');
        }

        $answer = DiscussionAnswer::create([
            'question_id' => $question->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'reply_to_id' => $data['reply_to_id'] ?? null,
        ]);

        return response()->json($answer->load(['user', 'replyTo.user']), 201);
    }

    public function destroyAnswer(Request $request, DiscussionAnswer $answer)
    {
        abort_unless($request->user()->isAdmin() || $answer->user_id === $request->user()->id, 403);
        $answer->delete();
        return response()->noContent();
    }

    public function reactQuestion(Request $request, DiscussionQuestion $question)
    {
        return $this->react($request, 'question', $question->id);
    }

    public function reactAnswer(Request $request, DiscussionAnswer $answer)
    {
        return $this->react($request, 'answer', $answer->id);
    }

    protected function react(Request $request, string $type, int $id)
    {
        $data = $request->validate(['emoji' => 'required|string|max:8']);
        $userId = $request->user()->id;

        $existing = DiscussionVote::where('user_id', $userId)
            ->where('votable_type', $type)
            ->where('votable_id', $id)
            ->first();

        if ($existing && $existing->emoji === $data['emoji']) {
            $existing->delete();
        } else {
            DiscussionVote::updateOrCreate(
                ['user_id' => $userId, 'votable_type' => $type, 'votable_id' => $id],
                ['emoji' => $data['emoji']]
            );
        }

        $rows = DiscussionVote::where('votable_type', $type)->where('votable_id', $id)->with('user:id,name')->get();
        $reactions = [];
        $mine = null;
        foreach ($rows as $row) {
            $reactions[$row->emoji] ??= ['count' => 0, 'users' => []];
            $reactions[$row->emoji]['count']++;
            $reactions[$row->emoji]['users'][] = $row->user->name ?? 'Unknown';
            if ($row->user_id === $userId) {
                $mine = $row->emoji;
            }
        }

        return response()->json(['reactions' => $reactions, 'my_reaction' => $mine]);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();
        $since = $user->last_seen_discussions_at;

        $messageCount = DiscussionQuestion::where('user_id', '!=', $user->id)
            ->when($since, fn ($q) => $q->where('created_at', '>', $since))
            ->count();

        $answerCount = DiscussionAnswer::where('user_id', '!=', $user->id)
            ->when($since, fn ($q) => $q->where('created_at', '>', $since))
            ->count();

        return response()->json(['unread' => $messageCount + $answerCount]);
    }

    public function markRead(Request $request)
    {
        $request->user()->update(['last_seen_discussions_at' => now()]);
        return response()->json(['ok' => true]);
    }
}