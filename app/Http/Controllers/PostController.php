<?php

namespace App\Http\Controllers;

use App\Http\Requests\postCreateRequest;
use App\Http\Requests\postUpdateRequest;
use App\Service\Post\PostService;

class PostController extends Controller
{
    public function __construct(private postService $postService)
    {
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(postCreateRequest $request)
    {
        try {
            $this->postService->create($request->DTO());
            return redirect()->route('index');
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function toggleStatus(int $id)
    {
        try {
            $this->postService->toggle($id);
            return redirect()->route('own.index');
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function delete(int $id)
    {
        try {
            $this->postService->delete($id);
            return redirect()->route('own.index');
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function update(int $id, PostUpdateRequest $request)
    {
        try {
            $this->postService->update($id, $request->DTO());
            return redirect()->route('own.index');
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }

    }

}
