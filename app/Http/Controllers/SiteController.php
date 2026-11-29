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

        return back()->with('success', 'Thanks! Nestlight will follow up within one business day.');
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
            'fertility-consult' => [
                'title' => 'Fertility Consult',
                'summary' => 'History review and pathway planning with clear next steps.',
                'body' => 'Nestlight attaches the plan to the chart before patients leave.',
                'image' => 'https://images.unsplash.com/photo-1581093588401-fbb62c8f1e95?auto=format&fit=crop&w=1600&q=80',
            ],
            'ivf-cycle' => [
                'title' => 'IVF Cycle',
                'summary' => 'Stimulation through retrieval with lab lot tracking.',
                'body' => 'Media and cryo inventory decrement against the cycle file.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e07e75cd5266?auto=format&fit=crop&w=1600&q=80',
            ],
            'iui-cycle' => [
                'title' => 'IUI Cycle',
                'summary' => 'Timed insemination with monitoring windows patients can see.',
                'body' => 'Trigger and procedure slots share one calendar.',
                'image' => 'https://images.unsplash.com/photo-1587854693411-b2796e3e3e1b?auto=format&fit=crop&w=1600&q=80',
            ],
            'egg-freezing' => [
                'title' => 'Egg Freezing',
                'summary' => 'Elective or medical freezing with storage status on the record.',
                'body' => 'Cryo inventory and billing phases stay linked.',
                'image' => 'https://images.unsplash.com/photo-1567427017945-0b971d51a83e?auto=format&fit=crop&w=1600&q=80',
            ],
            'fertility-diagnostics' => [
                'title' => 'Fertility Diagnostics',
                'summary' => 'Labs and imaging that feed the treatment plan.',
                'body' => 'Results flags block next steps until charts are complete.',
                'image' => 'https://images.unsplash.com/photo-1631815589968-fdb3f1fae1c5?auto=format&fit=crop&w=1600&q=80',
            ],
            'embryo-transfer' => [
                'title' => 'Embryo Transfer',
                'summary' => 'Transfer day planning with thaw and aftercare notes.',
                'body' => 'Transfer checklists attach before the procedure window.',
                'image' => 'https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
