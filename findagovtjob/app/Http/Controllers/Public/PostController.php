<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Exam;
use App\Models\Post;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PostController extends Controller
{
    public function show(string $type, string $slug): View
    {
        abort_unless(array_key_exists($type, Post::TYPES), 404);

        $post = Post::query()
            ->published()
            ->ofType($type)
            ->where('slug', $slug)
            ->with(['exam.department', 'department', 'qualification', 'state'])
            ->firstOrFail();

        $post->increment('views');

        $related = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->exam_id, fn ($q) => $q->where('exam_id', $post->exam_id), fn ($q) => $q->where('type', $post->type))
            ->latest('published_at')
            ->take(6)
            ->get();

        $categoryTabs = $this->categoryTabs($post);
        $relatedByCategory = collect($categoryTabs)->pluck('posts')->flatten(1)->unique('id');

        return view('public.show', [
            'navActive' => $type,
            'post' => $post,
            'related' => $related,
            'categoryTabs' => $categoryTabs,
            'relatedByCategory' => $relatedByCategory,
            'departments' => Department::query()->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])->orderBy('sort_order')->get(),
        ]);
    }

    public function exam(Exam $exam): View
    {
        $exam->load(['department', 'posts' => fn ($q) => $q->published()->latest('published_at')]);

        return view('public.exam', [
            'navActive' => 'jobs',
            'exam' => $exam,
            'departments' => Department::query()->withCount(['posts' => fn ($q) => $q->published()->ofType('job')])->orderBy('sort_order')->get(),
        ]);
    }

    /**
     * @return list<array{key:string,label:string,url:string,posts:Collection<int,Post>}>
     */
    private function categoryTabs(Post $post): array
    {
        $tabs = [];

        if ($post->qualification) {
            $tabs[] = [
                'key' => 'qual',
                'label' => $post->qualification->name,
                'url' => route('jobs.index', ['qualification' => $post->qualification->slug]),
                'posts' => Post::query()->published()->ofType('job')
                    ->where('qualification_id', $post->qualification_id)
                    ->where('id', '!=', $post->id)
                    ->latest('published_at')->take(6)->get(),
            ];
        }

        if ($post->state) {
            $tabs[] = [
                'key' => 'state',
                'label' => $post->state->name,
                'url' => route('jobs.index', ['state' => $post->state->slug]),
                'posts' => Post::query()->published()->ofType('job')
                    ->where('state_id', $post->state_id)
                    ->where('id', '!=', $post->id)
                    ->latest('published_at')->take(6)->get(),
            ];
        }

        if ($post->department) {
            $tabs[] = [
                'key' => 'dept',
                'label' => $post->department->name,
                'url' => route('jobs.index', ['department' => $post->department->slug]),
                'posts' => Post::query()->published()->ofType('job')
                    ->where('department_id', $post->department_id)
                    ->where('id', '!=', $post->id)
                    ->latest('published_at')->take(6)->get(),
            ];
        }

        return array_values(array_filter($tabs, fn ($tab) => $tab['posts']->isNotEmpty()));
    }
}
