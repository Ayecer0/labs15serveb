<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['datePublic', 'title', 'shortDesc', 'desc'];

    // У статьи много комментариев
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}