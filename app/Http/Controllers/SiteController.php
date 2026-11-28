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

        return back()->with('success', 'Thanks! Ribbonbatch will follow up within one business day.');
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
            'hard-candy-batch' => [
                'title' => 'Hard Candy Batch',
                'summary' => 'Cooked hard drops with flavor and color lot notes.',
                'body' => 'Ribbonbatch logs kettle temps so texture stays consistent across wholesale cartons.',
                'image' => 'https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?auto=format&fit=crop&w=1600&q=80',
            ],
            'gummy-run' => [
                'title' => 'Gummy Production Run',
                'summary' => 'Gummy runs with pectin or gelatin options labeled clearly.',
                'body' => 'Gummy jobs track set times and allergen notes on every lot.',
                'image' => 'https://images.unsplash.com/photo-1499195333224-1bdbf4258de7?auto=format&fit=crop&w=1600&q=80',
            ],
            'ribbon-sweet' => [
                'title' => 'Ribbon Sweet Line',
                'summary' => 'Pulled ribbon sweets for seasonal displays.',
                'body' => 'Ribbon lines reserve color lots so holiday shelves match the sample.',
                'image' => 'https://images.unsplash.com/photo-1514517220016-8b5afc0c7a4c?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label-pack' => [
                'title' => 'Private Label Pack',
                'summary' => 'Retailer-branded packs with approved artwork.',
                'body' => 'Private label jobs lock art files and piece counts before packaging day.',
                'image' => 'https://images.unsplash.com/photo-1575224300306-1b8da361464a?auto=format&fit=crop&w=1600&q=80',
            ],
            'seasonal-run' => [
                'title' => 'Seasonal Candy Run',
                'summary' => 'Holiday and event SKUs with published end dates.',
                'body' => 'Seasonal runs close when sugar lots end — no phantom inventory.',
                'image' => 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-carton' => [
                'title' => 'Wholesale Carton Program',
                'summary' => 'Cartons for shops with lot codes and reorder cadence.',
                'body' => 'Wholesale partners see shelf guidance tied to each carton invoice.',
                'image' => 'https://images.unsplash.com/photo-1606312619070-d48b4cbc43fd?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
