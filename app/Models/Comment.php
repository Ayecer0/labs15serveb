<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    // is_approved намеренно не в fillable: одобрять может только модератор
    protected $fillable = ['article_id', 'user_id', 'text'];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    // Комментарий принадлежит статье
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    // Комментарий принадлежит автору
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
