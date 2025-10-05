<?php

namespace App\DTO\Post;

use Illuminate\Http\UploadedFile;

class PostCreateDTO
{
    public string $title;
    public string $body;
    public string $pathImage;
    public function __construct(string $title, string $body)
    {
        $this->title = $title;
        $this->body = $body;
    }
    public static function fromRequest(array $data, ?UploadedFile $image = null): self
    {
        $dto = new self($data['title'], $data['body']);
        if ($image) {
            $dto->pathImage = $dto->storeImage($image);
        }
        return $dto;
    }

    protected function storeImage(UploadedFile $image): string
    {
        $path = storeFile($image, "images");
        return str_replace("public", "", $path);
    }

}
