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

        return back()->with('success', 'Thanks! Lanternwell will follow up within one business day.');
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
            'undergraduate-admissions' => [
                'title' => 'Undergraduate Admissions',
                'summary' => 'Application intake with document checklist and committee queue.',
                'body' => 'Lanternwell admissions desks log transcripts, essays, and interview notes on one ERP application record.',
                'image' => 'https://images.unsplash.com/photo-1562774053-76a701b92552?auto=format&fit=crop&w=1600&q=80',
            ],
            'undergraduate-programs' => [
                'title' => 'Undergraduate Programs',
                'summary' => 'Major maps, degree audits, and faculty advising blocks.',
                'body' => 'Program pages store catalog years and adviser notes registrars use before graduation clearance.',
                'image' => 'https://images.unsplash.com/photo-1523240791311-760e063f6116?auto=format&fit=crop&w=1600&q=80',
            ],
            'graduate-research' => [
                'title' => 'Graduate Research',
                'summary' => 'Lab onboarding, thesis committees, and stipend workflows.',
                'body' => 'Graduate research jobs track IRB status, committee rosters, and billing codes sponsors expect.',
                'image' => 'https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80',
            ],
            'student-services' => [
                'title' => 'Student Services',
                'summary' => 'Financial aid, wellness, and career desks with case notes.',
                'body' => 'Student services cases attach to the same profile housing and registrars reference.',
                'image' => 'https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80',
            ],
            'housing-registrar' => [
                'title' => 'Housing & Registrar',
                'summary' => 'Room contracts, course registration, and transcript requests.',
                'body' => 'Housing and registrar workflows gate holds so students see one consolidated status page.',
                'image' => 'https://images.unsplash.com/photo-1498243693201-029b51116855?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-education' => [
                'title' => 'Continuing Education',
                'summary' => 'Professional certificates, workforce cohorts, and alumni seminars.',
                'body' => 'Continuing ed enrollments stack toward degrees when learners later enter undergraduate admissions.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
