<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    public const POSITIONS = [
        'header' => 'Header (728×90)',
        'sidebar' => 'Sidebar (300×250)',
        'in_article' => 'In Article',
        'in_feed' => 'In Feed (listing)',
        'footer' => 'Footer (970×250)',
    ];

    protected $fillable = [
        'title', 'image_path', 'link_url', 'position', 'subtitle',
        'button_text', 'bg_color', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForPosition(Builder $query, string $position): Builder
    {
        return $query->active()->where('position', $position)->orderBy('sort_order');
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        // Public assets (e.g. images/ads/*.svg) live under /public
        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
