<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['email', 'topic', 'is_active', 'consented_at'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'consented_at' => 'datetime',
        ];
    }
}
