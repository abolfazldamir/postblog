<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'title',
        'body',
        'image',
        'is_published',
        'user_id'
    ];

    public function created_at() {
        return  parse_jalali($this->created_at)('full');
    }
}
