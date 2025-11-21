<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Tags\HasTags;

class Post extends Model
{
    use HasTags;

    protected $guarded = ["id"];
    protected $casts = [
        'content' => 'array'
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(PostComment::class, 'post_id', 'id');
    }

    public function galeries(): HasMany
    {
        return $this->hasMany(PostGalery::class, 'post_id', 'id');
    }
}
