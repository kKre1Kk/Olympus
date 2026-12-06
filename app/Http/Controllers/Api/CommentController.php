<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\God;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function index()
    {
        return CommentResource::collection(
            Comment::whereHas('god')->with(['user', 'god.user'])->latest()->get()
        );
    }

    public function show(Comment $comment)
    {
        abort_if($comment->god()->doesntExist(), 404);

        return new CommentResource($comment->load(['user', 'god.user']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'god_id' => ['required', 'integer', Rule::exists('gods', 'id')->whereNull('deleted_at')],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $god = God::findOrFail($data['god_id']);
        $comment = $god->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return (new CommentResource($comment->load(['user', 'god.user'])))
            ->response()->setStatusCode(201);
    }

    public function update(Request $request, Comment $comment)
    {
        abort_if($comment->god()->doesntExist(), 404);

        abort_unless(
            $request->user()->is_admin || $comment->user_id === $request->user()->id,
            403
        );

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update($data);

        return new CommentResource($comment->load(['user', 'god.user']));
    }
}
