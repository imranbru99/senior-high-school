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

        return back()->with('success', 'Thanks! Summitridge will follow up within one business day.');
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
            'senior-admissions' => [
                'title' => 'Senior Admissions Visit',
                'summary' => 'Transfer and rising-senior placement visit.',
                'body' => 'Summitridge visits include credit audits and grad-requirement mapping before enrollment acceptance.',
                'image' => 'https://images.unsplash.com/photo-1541332197800-0d67ad48114c?auto=format&fit=crop&w=1600&q=80',
            ],
            'capstone-academics' => [
                'title' => 'Capstone Academics',
                'summary' => 'Dual-credit, AP capstone, and CTE finish blocks.',
                'body' => 'Capstone blocks tie projects to grad checklists and college application timelines.',
                'image' => 'https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80',
            ],
            'varsity-athletics' => [
                'title' => 'Varsity Athletics',
                'summary' => 'Postseason-eligible sport registration.',
                'body' => 'Varsity desks track eligibility, travel releases, and pay-to-play on senior profiles.',
                'image' => 'https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80',
            ],
            'college-counseling' => [
                'title' => 'College Counseling',
                'summary' => 'FAFSA, essays, and application workflow sessions.',
                'body' => 'College counseling logs school lists, deadlines, and recommendation requests on the ERP.',
                'image' => 'https://images.unsplash.com/photo-1571268908658-916d646f8f63?auto=format&fit=crop&w=1600&q=80',
            ],
            'graduation-transcripts' => [
                'title' => 'Graduation Transcripts',
                'summary' => 'Final and mid-year transcripts for colleges.',
                'body' => 'Transcript jobs flag holds, NCAA paths, and commencement clearance.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'senior-year-events' => [
                'title' => 'Senior Year Events',
                'summary' => 'Prom, senior night, and commencement ticketing.',
                'body' => 'Senior events manage gown sizing, ticket caps, and accessibility seating.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
