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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Teacher Scheduler',
                'category' => 'Education',
                'blurb' => 'Learner code, Course, Fee balance, Quantity, Tax, Approved',
                'body' => 'Sableandco records Teacher Scheduler for Teacher Scheduler in Warsaw.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Teacher Scheduler',
                'category' => 'Education',
                'blurb' => 'Learner, Guardian, Attendance, Enrolled, Account, Phone',
                'body' => 'Sableandco records Accounts · Teacher Scheduler for Teacher Scheduler in Warsaw.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Sableandco',
                'category' => 'Education',
                'blurb' => 'Reference, Approved, Money note, Issued, Paid, Money state',
                'body' => 'Sableandco records Money · Sableandco for Teacher Scheduler in Warsaw.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Warsaw',
                'category' => 'Education',
                'blurb' => 'Station, Skill, Review, Badge, Emergency contact, Shift',
                'body' => 'Sableandco records Crew · Warsaw for Teacher Scheduler in Warsaw.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Teacher Scheduler',
                'category' => 'Education',
                'blurb' => 'Supplier contact, Ships from, Tax number, Pack quantity, Last cost, Lead days',
                'body' => 'Sableandco records Suppliers · Teacher Scheduler for Teacher Scheduler in Warsaw.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Sableandco',
                'category' => 'Education',
                'blurb' => 'Owner, Location, What happened, Severity, File reference, Cost impact',
                'body' => 'Sableandco records Diary · Sableandco for Teacher Scheduler in Warsaw.',
                'image' => '',
            ],
        ];
    }
}
