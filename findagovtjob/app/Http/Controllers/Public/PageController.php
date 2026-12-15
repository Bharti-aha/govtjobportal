<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Post;
use App\Models\SitePage;
use App\Models\State;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(SitePage $page): View
    {
        abort_unless($page->is_published, 404);

        $data = [
            'navActive' => 'page-'.$page->slug,
            'page' => $page,
        ];

        if ($page->slug === 'about') {
            $data['aboutStats'] = $this->aboutStats();
            $data['faqPreview'] = $this->faqPreview();
        }

        return view('public.page', $data);
    }

    /**
     * @return array<int, array{value: int, label: string}>
     */
    private function aboutStats(): array
    {
        $publishedPosts = Post::query()->published();

        return [
            ['value' => (clone $publishedPosts)->ofType('job')->count(), 'label' => 'Job notifications'],
            ['value' => (int) (clone $publishedPosts)->ofType('job')->sum('vacancies'), 'label' => 'Total vacancies listed'],
            ['value' => (clone $publishedPosts)->whereIn('type', ['result', 'admit_card', 'answer_key'])->count(), 'label' => 'Results, admit cards & keys'],
            ['value' => Department::query()->count(), 'label' => 'Departments covered'],
            ['value' => State::query()->count(), 'label' => 'States & regions'],
        ];
    }

    /**
     * @return array<int, array{question: string, answer: string}>
     */
    private function faqPreview(): array
    {
        $faqPage = SitePage::query()->where('slug', 'faq')->where('is_published', true)->first();

        if (! $faqPage) {
            return [];
        }

        preg_match_all('/<h3[^>]*>(.*?)<\/h3>\s*<p[^>]*>(.*?)<\/p>/is', (string) $faqPage->body_html, $matches, PREG_SET_ORDER);

        return collect($matches)
            ->take(4)
            ->map(fn (array $match): array => [
                'question' => trim(html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5)),
                'answer' => trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5)),
            ])
            ->all();
    }
}
