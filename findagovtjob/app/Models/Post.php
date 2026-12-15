<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'job' => 'Job',
        'result' => 'Result',
        'admit_card' => 'Admit Card',
        'answer_key' => 'Answer Key',
        'news' => 'News & Notice',
        'syllabus' => 'Syllabus',
    ];

    protected $fillable = [
        'type', 'exam_id', 'department_id', 'qualification_id', 'state_id', 'author_id',
        'title', 'slug', 'lead', 'authority', 'status', 'vacancies', 'last_date',
        'declared_at', 'published_at', 'is_verified', 'verified_at', 'verified_by',
        'source_url', 'badge_label', 'objection_start', 'objection_end',
        'facts', 'important_dates', 'tables', 'steps', 'bullets', 'official_links',
        'faqs', 'body_html', 'meta_title', 'meta_description', 'views',
    ];

    protected function casts(): array
    {
        return [
            'last_date' => 'date',
            'declared_at' => 'date',
            'published_at' => 'datetime',
            'verified_at' => 'datetime',
            'objection_start' => 'date',
            'objection_end' => 'date',
            'is_verified' => 'boolean',
            'facts' => 'array',
            'important_dates' => 'array',
            'tables' => 'array',
            'steps' => 'array',
            'bullets' => 'array',
            'official_links' => 'array',
            'faqs' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $model) {
            if (blank($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
            if ($model->status === 'published' && blank($model->published_at)) {
                $model->published_at = now();
            }
        });
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function qualification(): BelongsTo
    {
        return $this->belongsTo(Qualification::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function isClosingSoon(): bool
    {
        return $this->last_date
            && $this->last_date->isFuture()
            && $this->last_date->lte(now()->addDays(7));
    }

    public function daysLeft(): ?int
    {
        if (! $this->last_date || $this->last_date->endOfDay()->isPast()) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->last_date->copy()->startOfDay());
    }

    /**
     * @param  array<int, string>  $labels
     */
    public function factValue(array $labels): ?string
    {
        $wanted = array_map(fn (string $label): string => Str::lower(trim($label)), $labels);

        foreach ($this->facts ?? [] as $fact) {
            if (in_array(Str::lower(trim((string) ($fact['label'] ?? ''))), $wanted, true) && filled($fact['value'] ?? null)) {
                return (string) $fact['value'];
            }
        }

        return null;
    }

    public function isObjectionOpen(): bool
    {
        if (! $this->objection_start || ! $this->objection_end) {
            return false;
        }

        return now()->between($this->objection_start->startOfDay(), $this->objection_end->endOfDay());
    }

    public function publicPath(): string
    {
        return match ($this->type) {
            'job' => '/jobs/'.$this->slug,
            'result' => '/results/'.$this->slug,
            'admit_card' => '/admit-card/'.$this->slug,
            'answer_key' => '/answer-key/'.$this->slug,
            'news' => '/news/'.$this->slug,
            'syllabus' => '/syllabus/'.$this->slug,
            default => '/',
        };
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
