<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        $collection = PostResource::collection($posts)
            ->response()
            ->getData(true);

        return response()->json([
            'success' => true,
            'message' => 'Discussions retrieved successfully.',
            'data' => $collection['data'],
            'meta' => $collection['meta'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $post = $request->user()->posts()->create($validated);

        $post->load('user')->loadCount('comments');

        return response()->json([
            'success' => true,
            'message' => 'Discussion created successfully.',
            'data' => (new PostResource($post))->resolve($request),
        ], 201);
    }

    public function show(Request $request, Post $post)
    {
        $post->load(['user', 'comments.user'])
            ->loadCount('comments');

        return response()->json([
            'success' => true,
            'message' => 'Discussion retrieved successfully.',
            'data' => (new PostResource($post))->resolve($request),
        ]);
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this discussion.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $post->update($validated);

        $post->load('user')->loadCount('comments');

        return response()->json([
            'success' => true,
            'message' => 'Discussion updated successfully.',
            'data' => (new PostResource($post))->resolve($request),
        ]);
    }

    public function destroy(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this discussion.',
            ], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Discussion deleted successfully.',
        ]);
    }
}
