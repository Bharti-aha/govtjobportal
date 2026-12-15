<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Post;
use App\Models\Qualification;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __invoke(Request $request, string $type): View
    {
        abort_unless(array_key_exists($type, Post::TYPES), 404);

        $query = Post::query()
            ->published()
            ->ofType($type)
            ->with(['department', 'qualification', 'state']);

        if ($type === 'job') {
            if ($q = $request->string('q')->toString()) {
                $query->where(function ($builder) use ($q) {
                    $builder->where('title', 'like', "%{$q}%")
                        ->orWhere('authority', 'like', "%{$q}%")
                        ->orWhere('lead', 'like', "%{$q}%");
                });
            }

            if ($qual = $request->string('qualification')->toString()) {
                $query->whereHas('qualification', fn ($q) => $q->where('slug', $qual));
            }

            if ($dept = $request->string('department')->toString()) {
                $query->whereHas('department', fn ($q) => $q->where('slug', $dept));
            }

            if ($state = $request->string('state')->toString()) {
                $query->whereHas('state', fn ($q) => $q->where('slug', $state));
            }

            $query = match ($request->string('sort')->toString()) {
                'closing' => $query->orderByRaw('last_date is null')->orderBy('last_date'),
                'vacancies' => $query->orderByDesc('vacancies'),
                default => $query->latest('published_at'),
            };
        } else {
            $query->latest('published_at');
        }

        $meta = [
            'job' => ['Latest Government Jobs 2026', 'Browse verified Sarkari Naukri notifications across India.'],
            'result' => ['Latest Results', 'Download roll-number lists and check next-stage updates.'],
            'admit_card' => ['Admit Cards', 'Hall ticket download guides and official candidate login links.'],
            'answer_key' => ['Answer Keys', 'Provisional and final keys with objection windows.'],
            'news' => ['News & Notices', 'Official calendars, circulars and recruitment notices.'],
            'syllabus' => ['Syllabus & Exam Pattern', 'Subject-wise topics, marking schemes and PDF downloads.'],
        ];

        return view('public.listing', [
            'navActive' => $type,
            'type' => $type,
            'pageTitle' => $meta[$type][0],
            'pageLead' => $meta[$type][1],
            'posts' => $query->paginate(12)->withQueryString(),
            'departments' => Department::query()->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])->orderBy('sort_order')->get(),
            'qualifications' => Qualification::query()->orderBy('sort_order')->get(),
        ]);
    }
}
