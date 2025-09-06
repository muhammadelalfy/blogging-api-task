<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->authorizeResource(Comment::class, 'comment');
    }

    /**
     * Display comments for a specific post.
     */
    public function index(Post $post): AnonymousResourceCollection
    {
        $comments = $post->comments()
            ->with(['user', 'replies' => function ($query) {
                $query->approved()->with('user')->orderBy('created_at', 'asc');
            }])
            ->approved()
            ->whereNull('parent_id')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return CommentResource::collection($comments);
    }

    /**
     * Store a newly created comment.
     */
    public function store(StoreCommentRequest $request): CommentResource
    {
        $comment = Comment::create($request->validated());
        $comment->load(['user', 'post']);

        return new CommentResource($comment);
    }

    /**
     * Display the specified comment.
     */
    public function show(Comment $comment): CommentResource
    {
        $this->authorize('view', $comment);

        $comment->load(['user', 'post', 'replies' => function ($query) {
            $query->approved()->with('user');
        }]);

        return new CommentResource($comment);
    }

    /**
     * Update the specified comment.
     */
    public function update(StoreCommentRequest $request, Comment $comment): CommentResource
    {
        $comment->update($request->only(['content']));
        $comment->load(['user', 'post']);

        return new CommentResource($comment);
    }

    /**
     * Remove the specified comment.
     */
    public function destroy(Comment $comment): JsonResponse
    {
        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
        ]);
    }
}
