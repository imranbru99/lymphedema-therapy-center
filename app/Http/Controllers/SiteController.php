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

        return back()->with('success', 'Thanks! LumaFlow will follow up within one business day.');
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
            'lymphedema-evaluation' => [
                'title' => 'Lymphedema Evaluation',
                'summary' => 'Initial swelling and function assessment.',
                'body' => 'LumaFlow logs affected regions, symptom triggers, and baseline measures on the opening plan.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ba63b8?auto=format&fit=crop&w=1600&q=80',
            ],
            'complete-decongestive-therapy' => [
                'title' => 'Complete Decongestive Therapy',
                'summary' => 'Bandaging, skin care, and decongestion visits.',
                'body' => 'CDT plans publish wrap cadence, volume checks, and follow-up goals.',
                'image' => 'https://images.unsplash.com/photo-1551601651-bc60f2541889?auto=format&fit=crop&w=1600&q=80',
            ],
            'manual-lymphatic-drainage' => [
                'title' => 'Manual Lymphatic Drainage',
                'summary' => 'Hands-on drainage sessions with care notes.',
                'body' => 'Drainage visits attach tolerance notes and next self-care steps.',
                'image' => 'https://images.unsplash.com/photo-1581594693702-4ad1b7e0c0bb?auto=format&fit=crop&w=1600&q=80',
            ],
            'compression-fitting' => [
                'title' => 'Compression Fitting',
                'summary' => 'Garment sizing, fit checks, and wear guidance.',
                'body' => 'Compression jobs track size changes, order status, and wear schedules.',
                'image' => 'https://images.unsplash.com/photo-1588776813677-8976f7c47a2b?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-surgical-swelling-support' => [
                'title' => 'Post-Surgical Swelling Support',
                'summary' => 'Recovery-focused swelling care after procedures.',
                'body' => 'Post-op plans publish precautions, scar sensitivity notes, and recheck windows.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef1d2e5e8c8?auto=format&fit=crop&w=1600&q=80',
            ],
            'self-management-coaching' => [
                'title' => 'Self-Management Coaching',
                'summary' => 'Home routines for long-term swelling control.',
                'body' => 'Coaching visits tie wrapping, movement, and skin-care habits to realistic daily routines.',
                'image' => 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
