<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Post;
use App\Models\Qualification;
use App\Models\State;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $jobs = Post::query()
            ->published()
            ->ofType('job')
            ->with(['department', 'qualification', 'state'])
            ->latest('published_at')
            ->take(12)
            ->get();

        $closingSoon = Post::query()
            ->published()
            ->ofType('job')
            ->whereNotNull('last_date')
            ->whereBetween('last_date', [now()->toDateString(), now()->addDays(14)->toDateString()])
            ->orderBy('last_date')
            ->take(6)
            ->get();

        $ticker = Post::query()
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();

        $updates = Post::query()
            ->published()
            ->whereIn('type', ['result', 'admit_card', 'answer_key'])
            ->with(['department'])
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('public.home', [
            'navActive' => 'home',
            'jobCount' => Post::query()->published()->ofType('job')
                ->where(fn ($q) => $q->whereNull('last_date')->orWhere('last_date', '>=', now()->toDateString()))
                ->count(),
            'closingCount' => Post::query()->published()->ofType('job')
                ->whereBetween('last_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
                ->count(),
            'resultCount' => Post::query()->published()->ofType('result')
                ->where('published_at', '>=', now()->subDays(30))
                ->count(),
            'admitCount' => Post::query()->published()->ofType('admit_card')
                ->where('published_at', '>=', now()->subDays(30))
                ->count(),
            'jobs' => $jobs,
            'jobTabs' => $jobs->pluck('department')->filter()->unique('id')->take(4)->values(),
            'closingSoon' => $closingSoon,
            'ticker' => $ticker,
            'updates' => $updates,
            'popularExams' => $this->popularExams(),
            'departments' => Department::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->orderBy('sort_order')
                ->get(),
            'qualifications' => Qualification::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->orderBy('sort_order')
                ->get(),
            'states' => State::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->orderBy('sort_order')
                ->get(),
            'browseQualifications' => Qualification::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->whereIn('slug', ['10th', '12th', 'iti', 'diploma', 'graduate', 'postgraduate'])
                ->orderBy('sort_order')
                ->get(),
            'browseStates' => State::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->whereIn('slug', ['uttar-pradesh', 'bihar', 'delhi', 'rajasthan', 'madhya-pradesh', 'maharashtra'])
                ->orderBy('sort_order')
                ->get(),
            'browseDepartments' => Department::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->whereIn('slug', ['ssc', 'upsc', 'railway', 'banking', 'police', 'defence', 'teaching'])
                ->orderBy('sort_order')
                ->get(),
            'popularCategories' => $this->popularCategories(),
        ]);
    }

    /**
     * @return list<array{label: string, count: int, url: string}>
     */
    private function popularCategories(): array
    {
        $catalog = [
            ['label' => '12th Pass Jobs', 'type' => 'qualification', 'slug' => '12th'],
            ['label' => 'Graduate Jobs', 'type' => 'qualification', 'slug' => 'graduate'],
            ['label' => 'Railway Jobs', 'type' => 'department', 'slug' => 'railway'],
            ['label' => 'Banking Jobs', 'type' => 'department', 'slug' => 'banking'],
            ['label' => 'Teaching Jobs', 'type' => 'department', 'slug' => 'teaching'],
            ['label' => 'Police Jobs', 'type' => 'department', 'slug' => 'police'],
        ];

        return array_map(function (array $item): array {
            if ($item['type'] === 'qualification') {
                $model = Qualification::query()
                    ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                    ->where('slug', $item['slug'])
                    ->first();

                return [
                    'label' => $item['label'],
                    'count' => (int) ($model?->posts_count ?? 0),
                    'url' => route('jobs.index', ['qualification' => $item['slug']]),
                ];
            }

            $model = Department::query()
                ->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])
                ->where('slug', $item['slug'])
                ->first();

            return [
                'label' => $item['label'],
                'count' => (int) ($model?->posts_count ?? 0),
                'url' => route('jobs.index', ['department' => $item['slug']]),
            ];
        }, $catalog);
    }

    /**
     * @return list<array{title: string, stages: string, body: string, eligibility: string, short: string, updates: int, url: string}>
     */
    private function popularExams(): array
    {
        $exams = Exam::query()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->get()
            ->keyBy('slug');

        $catalog = [
            ['title' => 'SSC CGL', 'short' => 'CGL', 'body' => 'Staff Selection Commission', 'eligibility' => 'Graduate', 'stages' => 'Notification · Admit card · Result', 'slugs' => ['ssc-cgl-2026']],
            ['title' => 'UPSC CSE', 'short' => 'CSE', 'body' => 'Union Public Service Commission', 'eligibility' => 'Graduate', 'stages' => 'Calendar · Prelims · Mains', 'slugs' => ['upsc-cse-2026']],
            ['title' => 'RRB NTPC', 'short' => 'RRB', 'body' => 'Railway Recruitment Boards', 'eligibility' => '12th / Graduate', 'stages' => 'Recruitment · Answer key', 'slugs' => ['rrb-ntpc-2026', 'rrb-technician-2026']],
            ['title' => 'IBPS PO', 'short' => 'PO', 'body' => 'Institute of Banking Personnel Selection', 'eligibility' => 'Graduate', 'stages' => 'Application · Exam · Result', 'slugs' => ['ibps-po-2026']],
            ['title' => 'SSC CHSL', 'short' => 'CHSL', 'body' => 'Staff Selection Commission', 'eligibility' => '12th Pass', 'stages' => 'Notification · Tier updates', 'slugs' => ['ssc-chsl-2026']],
            ['title' => 'CTET', 'short' => 'TET', 'body' => 'Central Board of Secondary Education', 'eligibility' => 'D.El.Ed / B.Ed', 'stages' => 'Application · Admit card', 'slugs' => ['ctet-2026']],
            ['title' => 'NEET UG', 'short' => 'NEET', 'body' => 'National Testing Agency', 'eligibility' => '12th (PCB)', 'stages' => 'Admission · Counselling', 'slugs' => ['neet-ug-2026']],
            ['title' => 'State Police Exams', 'short' => 'POL', 'body' => 'State Police Recruitment Boards', 'eligibility' => '10th / 12th', 'stages' => 'Vacancies · Physical test', 'slugs' => ['state-police-exams']],
        ];

        return array_map(function (array $item) use ($exams): array {
            $exam = null;
            foreach ($item['slugs'] as $slug) {
                if ($exams->has($slug)) {
                    $exam = $exams->get($slug);
                    break;
                }
            }

            return [
                'title' => $item['title'],
                'short' => $item['short'],
                'body' => $item['body'],
                'eligibility' => $item['eligibility'],
                'stages' => $item['stages'],
                'updates' => (int) ($exam?->posts_count ?? 0),
                'url' => $exam
                    ? route('exam.show', $exam)
                    : route('jobs.index', ['q' => $item['title']]),
            ];
        }, $catalog);
    }
}
