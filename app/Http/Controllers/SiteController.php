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

        return back()->with('success', 'Thanks! Techvale will follow up within one business day.');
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
            'tech-admissions-tour' => [
                'title' => 'Tech Admissions Tour',
                'summary' => 'Tech Admissions Tour desk with pathway and eligibility Q&A.',
                'body' => 'Techvale tech admissions tour logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1518770660439-463619266798?auto=format&fit=crop&w=1600&q=80',
            ],
            'cs-engineering-pathways' => [
                'title' => 'CS & Engineering Pathways',
                'summary' => 'CS desk with pathway and eligibility Q&A.',
                'body' => 'Techvale cs & engineering pathways logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79da864c3a?auto=format&fit=crop&w=1600&q=80',
            ],
            'maker-lab-block' => [
                'title' => 'Maker Lab Block',
                'summary' => 'Maker Lab Block desk with pathway and eligibility Q&A.',
                'body' => 'Techvale maker lab block logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'hackathon-demo-day' => [
                'title' => 'Hackathon & Demo Day',
                'summary' => 'Hackathon desk with pathway and eligibility Q&A.',
                'body' => 'Techvale hackathon & demo day logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tech-career-counseling' => [
                'title' => 'Tech Career Counseling',
                'summary' => 'Tech Career Counseling desk with pathway and eligibility Q&A.',
                'body' => 'Techvale tech career counseling logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80',
            ],
            'transcript-git-portfolio' => [
                'title' => 'Transcript & Git Portfolio',
                'summary' => 'Transcript desk with pathway and eligibility Q&A.',
                'body' => 'Techvale transcript & git portfolio logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1555066931-4366d14bab8c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
