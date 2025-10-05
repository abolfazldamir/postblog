<?php

namespace App\Http\Requests;

use App\DTO\Post\PostCreateDTO;
use App\DTO\Post\PostUpdateDTO;
use Illuminate\Foundation\Http\FormRequest;

class postUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }
    public function DTO(): PostUpdateDTO
    {
        $vaildated = $this->validated();
        return PostUpdateDTO::fromRequest($vaildated, $this->file('image'));
    }
}
