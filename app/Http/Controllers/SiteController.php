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

        return back()->with('success', 'Thanks! Formwell will follow up within one business day.');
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
            'reformer-one-on-one' => [
                'title' => 'Reformer 1:1',
                'summary' => 'Private reformer sessions with spring and cue notes every visit.',
                'body' => 'Formwell assigns apparatus by client history so tension settings are not reinvented mid-session.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'duet-sessions' => [
                'title' => 'Duet Sessions',
                'summary' => 'Two-client reformers with shared programming and honest ratios.',
                'body' => 'Duets book two reformers and one instructor — coverage is checked before confirmation.',
                'image' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'mat-class-packs' => [
                'title' => 'Mat Class Packs',
                'summary' => 'Small-group mat classes with prop inventory tracked per room.',
                'body' => 'Mat packs include attendance caps so cues stay personal.',
                'image' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'postpartum-return' => [
                'title' => 'Postpartum Return-to-Core',
                'summary' => 'Gradual series with clearance notes on the client file.',
                'body' => 'Postpartum packages require intake before loading springs or advanced flexion.',
                'image' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=80',
            ],
            'tower-sessions' => [
                'title' => 'Tower Sessions',
                'summary' => 'Cadillac/tower work for mobility and controlled strength.',
                'body' => 'Tower time is scheduled against equipment availability, not wishful overlap.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-mobility' => [
                'title' => 'Corporate Desk Mobility',
                'summary' => 'On-site micro-sessions for Seattle offices fighting desk posture.',
                'body' => 'Corporate jobs include floor notes and invoice codes per company.',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
