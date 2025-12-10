<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;
use App\Repository\PostRepository;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected PostRepository $postRepository;
    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function index(Request $request)
    {
        return $this->postRepository->getAllPosts($request);
    }

    public function store(PostStoreRequest $request)
    {
        return $this->postRepository->createPost($request->validated());
    }

    public function show($id)
    {
        return $this->postRepository->getPostById($id);
    }

    public function update(PostUpdateRequest $request, $id)
    {
        return $this->postRepository->updatePost($id, $request->validated());
    }

    public function destroy($id)
    {
        return $this->postRepository->deletePost($id);
    }
}
