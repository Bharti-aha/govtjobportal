<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Exam extends Model
{
    protected $fillable = [
        'title', 'slug', 'department_id', 'cycle_year', 'status',
        'current_stage', 'lifecycle', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'lifecycle' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Exam $model) {
            if (blank($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
