<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErrorReport extends Model
{
    protected $fillable = [
        'post_id', 'url', 'issue_type', 'message', 'reporter_email', 'status',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
