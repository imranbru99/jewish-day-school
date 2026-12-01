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

        return back()->with('success', 'Thanks! Menorahlane will follow up within one business day.');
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
            'shul-admissions-tour' => [
                'title' => 'Shul Admissions Tour',
                'summary' => 'Shul Admissions Tour intake with ERP tracking.',
                'body' => 'Menorahlane shul admissions tour desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80',
            ],
            'day-school-enrollment' => [
                'title' => 'Day School Enrollment',
                'summary' => 'Day School Enrollment intake with ERP tracking.',
                'body' => 'Menorahlane day school enrollment desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80',
            ],
            'hebrew-talmud-block' => [
                'title' => 'Hebrew & Talmud Block',
                'summary' => 'Hebrew & Talmud Block intake with ERP tracking.',
                'body' => 'Menorahlane hebrew & talmud block desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-shabbat-conference' => [
                'title' => 'Family Shabbat Conference',
                'summary' => 'Family Shabbat Conference intake with ERP tracking.',
                'body' => 'Menorahlane family shabbat conference desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1544776191772-fa72bf94003b?auto=format&fit=crop&w=1600&q=80',
            ],
            'after-school-club' => [
                'title' => 'After-School Club',
                'summary' => 'After-School Club intake with ERP tracking.',
                'body' => 'Menorahlane after-school club desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1587651257900-6c2171637c51?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-camp-shalom' => [
                'title' => 'Summer Camp Shalom',
                'summary' => 'Summer Camp Shalom intake with ERP tracking.',
                'body' => 'Menorahlane summer camp shalom desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1523245800774-8f2160e47475?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
