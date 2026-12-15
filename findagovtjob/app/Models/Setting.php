<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $cacheKey = "setting.{$key}";

        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);

            // Old cache entries stored Eloquent models; drop them if found.
            if (is_object($cached)) {
                Cache::forget($cacheKey);
            } else {
                return $cached ?? $default;
            }
        }

        $value = static::query()->where('key', $key)->first()?->value;
        Cache::forever($cacheKey, $value);

        return $value ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("setting.{$key}");
    }

    /**
     * @return array<string, mixed>
     */
    public static function siteDefaults(): array
    {
        return [
            'name' => 'FindAGovtJob',
            'tagline' => "India's trusted destination for government job & exam updates",
            'timezone' => 'Asia/Kolkata',
            'meta_description' => 'Browse verified government job vacancies, results, admit cards, answer keys and syllabus across India.',
            'footer_about' => 'Independent portal for verified Indian government job notifications, results, admit cards, answer keys and syllabus. Always apply on official websites only.',
            'copyright_text' => '© {year} FindAGovtJob. All rights reserved.',
            'disclaimer_line' => 'Not affiliated with any government body.',
            'show_admin_login' => true,
            'about_url' => '',
            'privacy_url' => '',
            'disclaimer_url' => '',
            'editorial_url' => '',
            'contact_email' => '',
            'whatsapp' => '',
            'phone' => '',
            'support_hours' => 'Monday to Saturday, 10:00 AM to 6:00 PM',
            'office_address' => '',
            'facebook_url' => '',
            'telegram_url' => '',
            'twitter_url' => '',
            'youtube_url' => '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function site(): array
    {
        return array_merge(static::siteDefaults(), static::get('site', []));
    }
}
