<?php

namespace App\Repository\Post;

use App\DTO\Post\PostCreateDTO;
use App\DTO\Post\PostUpdateDTO;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostRepository
{
    public function __construct(private Post $post)
    {
    }

    public function create(PostCreateDTO $postCreateDTO){
        $data =[
            'title' => $postCreateDTO->title,
            'body' => $postCreateDTO->body,
            'image'=> $postCreateDTO->pathImage,
            'user_id'=>Auth::user()->id
        ];
        $this->post->create($data);
    }
    public function search(?string $search_query){

        $query = $this->post->where('is_published','=',1)->newQuery();
        if ($search_query) {
            $query->where('title', 'like', "%{$search_query}%");
        }

        return $query->latest()->paginate(10);
    }
    public function ownSearch(?string $search_query){

        $query = $this->post->where('user_id','=',Auth::user()->id)->newQuery();
        if ($search_query) {
            $query->where('title', 'like', "%{$search_query}%");
        }

        return $query->latest()->paginate(10);
    }
    public function toggle(int $id){
        $post = $this->post->where('id','=',$id)->first();
        $post->is_published = !$post->is_published;
        $post->save();
    }
    public function delete(int $id){
        $post = $this->post->where('id','=',$id)->first();
        $post->delete();
    }
    public function update(int $id, PostUpdateDTO $postUpdateDTO){
        $post = $this->post->where('id','=',$id)->first();
        $post->title = $postUpdateDTO->title;
        $post->body = $postUpdateDTO->body;
        if ($postUpdateDTO->pathImage){
            $post->image =  $postUpdateDTO->pathImage;
        }
        $post->save();

    }



}
