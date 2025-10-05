<?php

namespace App\Service\Post;

use App\DTO\Post\PostCreateDTO;
use App\DTO\Post\PostUpdateDTO;
use App\Models\Post;
use App\Repository\Post\PostRepository;

class PostService
{
    public function __construct(private PostRepository $postRepository)
    {
    }

    public function create(PostCreateDTO $postCreateDTO){
        $this->postRepository->create($postCreateDTO);
    }

    public function search(?string $query)
    {
        return $this->postRepository->search($query);
    }
    public function ownSearch(?string $query)
    {
        return $this->postRepository->ownSearch($query);
    }

    public function toggle(int $id)
    {
        return $this->postRepository->toggle($id);
    }

    public function delete(int $id)
    {
         $this->postRepository->delete($id);
    }

    public function update(int $id, PostUpdateDTO $postUpdateDTO)
    {
        $this->postRepository->update($id, $postUpdateDTO);
    }

}
