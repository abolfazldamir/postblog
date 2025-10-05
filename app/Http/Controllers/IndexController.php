<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Service\Post\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    public function __construct(private PostService $postService)
    {
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $posts = $this->postService->search($search);
        return view('index', compact('user', 'posts','search'));
    }

    public function ownIndex(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $posts = $this->postService->ownSearch($search);
        return view('ownIndex', compact('user', 'posts','search'));
    }
}
