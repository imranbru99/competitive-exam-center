<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Meritforge will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'merit-assessment' => [
                'title' => 'Merit Assessment',
                'summary' => 'Merit Assessment with ERP-tracked enrollments.',
                'body' => 'Meritforge merit assessment desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'foundations-cohort' => [
                'title' => 'Foundations Cohort',
                'summary' => 'Foundations Cohort with ERP-tracked enrollments.',
                'body' => 'Meritforge foundations cohort desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
            'speed-math-drills' => [
                'title' => 'Speed-Math Drills',
                'summary' => 'Speed-Math Drills with ERP-tracked enrollments.',
                'body' => 'Meritforge speed-math drills desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-mock-paper-lab' => [
                'title' => 'Full Mock Paper Lab',
                'summary' => 'Full Mock Paper Lab with ERP-tracked enrollments.',
                'body' => 'Meritforge full mock paper lab desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80',
            ],
            'interview-coaching' => [
                'title' => 'Interview Coaching',
                'summary' => 'Interview Coaching with ERP-tracked enrollments.',
                'body' => 'Meritforge interview coaching desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'rank-booster-revision' => [
                'title' => 'Rank Booster Revision',
                'summary' => 'Rank Booster Revision with ERP-tracked enrollments.',
                'body' => 'Meritforge rank booster revision desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
