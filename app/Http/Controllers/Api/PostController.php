<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
        $this->authorizeResource(Post::class, 'post');
    }

    /**
     * Display a listing of posts.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = Post::query()
            ->with(['user', 'category'])
            ->withCount('comments')
            ->when($request->has('category'), function ($query) use ($request) {
                return $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            })
            ->when($request->has('status'), function ($query) use ($request) {
                return $query->where('status', $request->status);
            })
            ->when(!$request->user(), function ($query) {
                return $query->published();
            })
            ->when($request->has('search'), function ($query) use ($request) {
                return $query->where(function ($q) use ($request) {
                    $q->where('title', 'ILIKE', "%{$request->search}%")
                      ->orWhere('content', 'ILIKE', "%{$request->search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return PostResource::collection($posts);
    }

    /**
     * Store a newly created post.
     */
    public function store(StorePostRequest $request): PostResource
    {
        $post = Post::create($request->validated());
        $post->load(['user', 'category']);

        return new PostResource($post);
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post): PostResource
    {
        $this->authorize('view', $post);

        $post->load([
            'user',
            'category',
            'comments' => function ($query) {
                $query->approved()
                      ->with(['user', 'replies' => function ($q) {
                          $q->approved()->with('user');
                      }])
                      ->whereNull('parent_id')
                      ->orderBy('created_at', 'asc');
            }
        ]);

        return new PostResource($post);
    }

    /**
     * Update the specified post.
     */
    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        $post->update($request->validated());
        $post->load(['user', 'category']);

        return new PostResource($post);
    }

    /**
     * Remove the specified post.
     */
    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully.',
        ]);
    }
}
