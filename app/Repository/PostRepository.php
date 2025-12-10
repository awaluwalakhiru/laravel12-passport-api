<?php

namespace App\Repository;

use App\Http\Resources\PostResource;
use App\Interfaces\PostInterface;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PostRepository implements PostInterface
{
    public function getAllPosts()
    {
        // Implement logic to get all posts
        $user = Auth::user();
        $posts = PostResource::collection(Post::with('user')
            ->where('user_id', $user->id)
            ->paginate());
        return response()->json($posts, Response::HTTP_FOUND);
    }

    public function getPostById($id)
    {
        // Implement logic to get a post by ID
        $post = new PostResource(Post::with('user')->find($id));
        return response()->json($post, Response::HTTP_FOUND);
    }

    public function createPost(array $data)
    {
        // Implement logic to create a new post
        $inserted = [
            'title' => $data['title'],
            'body' => $data['body'],
        ];
        $post = Auth::user()->posts()->create($inserted);
        return response()->json(['message' => 'Post created', 'post' => $post], Response::HTTP_CREATED);
    }

    public function updatePost($id, array $data)
    {
        // Implement logic to update a post
        $post = Post::find($id);
        if ($post) {
            $updated = [
                'title' => $data['title'],
                'body' => $data['body'],
            ];
            $post->update($updated);
            return response()->json(['message' => 'Post updated', 'post' => $post], Response::HTTP_OK);
        }

        return response()->json(['message' => 'Post updated Failed', 'post' => null], Response::HTTP_BAD_REQUEST);
    }

    public function deletePost($id)
    {
        // Implement logic to delete a post
        $post = Post::find($id);
        if ($post) {
            $post->delete();
            return response()->json(['message' => 'Post deleted'], Response::HTTP_NO_CONTENT);
        }
        return response()->json(['message' => 'Post deletion failed'], Response::HTTP_BAD_REQUEST);
    }
}
