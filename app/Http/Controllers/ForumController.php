<?php

namespace App\Http\Controllers;

use App\Models\DownloadResource;
use App\Models\ForumCategory;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use App\Models\User;
use App\Models\UserBookProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ForumController extends Controller
{
    public function index(Request $request): Response
    {
        $categorySlug = $request->string('categoria')->toString();
        $search = $request->string('busca')->toString();
        $filter = $request->string('filtro')->toString();

        $categories = ForumCategory::withCount('topics')
            ->with(['topics' => function ($q) {
                $q->with('author:id,name,rank')
                    ->withCount('replies')
                    ->latest('last_replied_at')
                    ->take(1);
            }])
            ->orderBy('sort_order')
            ->get()
            ->map(function (ForumCategory $cat) {
                $latest = $cat->topics->first();
                $repliesSum = ForumReply::whereHas('topic', fn ($q) => $q->where('category_id', $cat->id))->count();

                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'group_name' => $cat->group_name,
                    'badge_label' => $cat->badge_label,
                    'icon' => $cat->icon,
                    'description' => $cat->description,
                    'topics_count' => $cat->topics_count,
                    'replies_count' => $repliesSum,
                    'latest_topic' => $latest ? [
                        'title' => $latest->title,
                        'slug' => $latest->slug,
                        'author_name' => $latest->author?->name,
                        'updated_human' => $latest->last_replied_at?->diffForHumans() ?? $latest->created_at?->diffForHumans(),
                    ] : null,
                ];
            });

        $pinnedTopic = ForumTopic::with(['author:id,name,fief,rank', 'category:id,name,slug'])
            ->withCount('replies')
            ->where('is_pinned', true)
            ->latest()
            ->first();

        $topicsQuery = ForumTopic::with(['author:id,name,fief,rank', 'category:id,name,slug'])
            ->withCount('replies')
            ->when($pinnedTopic && !$search && !$categorySlug && !$filter, fn ($q) => $q->where('id', '!=', $pinnedTopic->id))
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%")
                        ->orWhere('fief_origin', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'sem-resposta', fn ($q) => $q->doesntHave('replies'))
            ->when($filter === 'destaque', fn ($q) => $q->orderByDesc('likes_count'))
            ->when($filter !== 'destaque', fn ($q) => $q->orderByDesc('last_replied_at')->orderByDesc('created_at'));

        $topics = $topicsQuery->paginate(10)->withQueryString();

        $trendingTopics = ForumTopic::with(['author:id,name,rank'])
            ->withCount('replies')
            ->orderByDesc('likes_count')
            ->take(4)
            ->get();

        $recentReplies = ForumReply::with(['author:id,name,fief,rank', 'topic:id,title,slug'])
            ->latest()
            ->take(4)
            ->get()
            ->map(fn (ForumReply $reply) => [
                'id' => $reply->id,
                'body' => $reply->body,
                'author_name' => $reply->author?->name,
                'author_rank' => $reply->author?->rank,
                'topic_title' => $reply->topic?->title,
                'topic_slug' => $reply->topic?->slug,
                'created_human' => $reply->created_at?->diffForHumans(),
            ]);

        $activeRangers = User::select('id', 'name', 'fief', 'rank')
            ->orderByRaw("CASE `rank` WHEN 'gold' THEN 1 WHEN 'silver' THEN 2 ELSE 3 END")
            ->take(10)
            ->get();

        $newestMember = User::latest()->value('name') ?? 'Will_Treaty';

        $downloads = DownloadResource::orderByDesc('downloads_count')->get();
        $allMembers = User::select('id', 'name', 'fief', 'rank')
            ->withCount(['topics', 'replies'])
            ->orderByRaw("CASE `rank` WHEN 'gold' THEN 1 WHEN 'silver' THEN 2 ELSE 3 END")
            ->get();

        $user = $request->user();
        $userReadCodes = [];
        $userWantCodes = [];
        $myTopics = [];
        $memberStats = ['topics_count' => 0, 'replies_count' => 0];

        if ($user) {
            $userReadCodes = UserBookProgress::where('user_id', $user->id)
                ->where('is_read', true)
                ->pluck('book_code')
                ->all();

            $userWantCodes = UserBookProgress::where('user_id', $user->id)
                ->where('is_read', false)
                ->pluck('book_code')
                ->all();

            $myTopics = ForumTopic::with('category:id,name,slug')
                ->withCount('replies')
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            $memberStats = [
                'topics_count' => $user->topics()->count(),
                'replies_count' => $user->replies()->count(),
            ];
        }

        return Inertia::render('Forum/Index', [
            'categories' => $categories,
            'pinnedTopic' => $pinnedTopic,
            'topics' => $topics,
            'trendingTopics' => $trendingTopics,
            'recentReplies' => $recentReplies,
            'activeRangers' => $activeRangers,
            'allMembers' => $allMembers,
            'downloads' => $downloads,
            'userReadCodes' => $userReadCodes,
            'userWantCodes' => $userWantCodes,
            'myTopics' => $myTopics,
            'memberStats' => $memberStats,
            'initialTab' => $request->string('aba')->toString() ?: 'forum',
            'filters' => [
                'categoria' => $categorySlug,
                'busca' => $search,
                'filtro' => $filter,
            ],
            'forumStats' => [
                'topics_total' => ForumTopic::count(),
                'replies_total' => ForumReply::count(),
                'members_total' => User::count(),
                'newest_member' => $newestMember,
            ],
            'rankCounts' => [
                'bronze' => User::where('rank', 'bronze')->count(),
                'silver' => User::where('rank', 'silver')->count(),
                'gold' => User::where('rank', 'gold')->count(),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Forum/Create', [
            'categories' => ForumCategory::orderBy('sort_order')->get(['id', 'name', 'slug', 'icon']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:forum_categories,id'],
            'title' => ['required', 'string', 'min:6', 'max:160'],
            'body' => ['required', 'string', 'min:20'],
            'fief_origin' => ['required', 'string', 'max:100'],
            'book_ref' => ['nullable', 'string', 'max:120'],
            'has_spoiler' => ['boolean'],
            'is_canon_research' => ['boolean'],
            'is_fanwork' => ['boolean'],
            'files.*' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,pdf', 'max:15360'],
        ]);

        $attachmentPaths = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('forum-attachments', 'public');
                $attachmentPaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                ];
            }
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug . '-' . Str::lower(Str::random(5));

        $topic = ForumTopic::create([
            'category_id' => $validated['category_id'],
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'body' => $validated['body'],
            'fief_origin' => $validated['fief_origin'],
            'book_ref' => $validated['book_ref'] ?: null,
            'has_spoiler' => (bool) ($validated['has_spoiler'] ?? false),
            'is_canon_research' => (bool) ($validated['is_canon_research'] ?? false),
            'is_fanwork' => (bool) ($validated['is_fanwork'] ?? false),
            'attachments' => $attachmentPaths ?: null,
            'last_replied_at' => now(),
        ]);

        return redirect()
            ->route('forum.show', $topic->slug)
            ->with('success', 'Despacho arquivado e transmitido pelos mensageiros dos 50 Feudos!');
    }

    public function show(Request $request, ForumTopic $topic): Response
    {
        $topic->increment('views_count');
        $topic->load([
            'author:id,name,fief,rank,bio',
            'category:id,name,slug,icon',
            'replies.author:id,name,fief,rank',
        ]);

        $hasLiked = $request->user()
            ? $topic->likedByUsers()->where('user_id', $request->user()->id)->exists()
            : false;

        return Inertia::render('Forum/Show', [
            'topic' => $topic,
            'hasLiked' => $hasLiked,
        ]);
    }

    public function storeReply(Request $request, ForumTopic $topic): RedirectResponse
    {
        if ($topic->is_locked) {
            return back()->with('error', 'Este pergaminho foi selado pelo Conselho e não aceita novas respostas.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        ForumReply::create([
            'topic_id' => $topic->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        $topic->update(['last_replied_at' => now()]);

        return back()->with('success', 'Sua flecha de resposta foi registrada na Távola.');
    }

    public function toggleLike(Request $request, ForumTopic $topic): RedirectResponse
    {
        $userId = $request->user()->id;

        if ($topic->likedByUsers()->where('user_id', $userId)->exists()) {
            $topic->likedByUsers()->detach($userId);
            $topic->decrement('likes_count');
        } else {
            $topic->likedByUsers()->attach($userId);
            $topic->increment('likes_count');
        }

        return back();
    }
}
