<?php

namespace App\Http\Controllers;

use App\Models\DownloadResource;
use App\Models\ForumTopic;
use App\Models\MemorialTribute;
use App\Models\User;
use App\Models\UserBookProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortalController extends Controller
{
    public function home(): Response
    {
        $recentTopics = ForumTopic::with(['author:id,name,fief,rank', 'category:id,name,slug'])
            ->withCount('replies')
            ->latest('last_replied_at')
            ->take(4)
            ->get();

        return Inertia::render('Home', [
            'recentTopics' => $recentTopics,
            'stats' => [
                'members' => max(User::count(), 4820),
                'topics' => ForumTopic::count(),
                'tributes' => MemorialTribute::count(),
            ],
        ]);
    }

    public function books(Request $request): Response
    {
        $readCodes = [];
        if ($request->user()) {
            $readCodes = UserBookProgress::where('user_id', $request->user()->id)
                ->where('is_read', true)
                ->pluck('book_code')
                ->all();
        }

        return Inertia::render('Books/Index', [
            'initialReadCodes' => $readCodes,
        ]);
    }

    public function myShelf(): RedirectResponse
    {
        return redirect()->route('forum.index', ['aba' => 'estante']);
    }

    public function bulkBookProgress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:mark_all,clear_all'],
            'book_codes' => ['array'],
            'book_codes.*' => ['string', 'max:20'],
        ]);

        $userId = $request->user()->id;

        if ($validated['action'] === 'clear_all') {
            UserBookProgress::where('user_id', $userId)->delete();
        } else {
            foreach ($validated['book_codes'] ?? [] as $code) {
                UserBookProgress::updateOrCreate(
                    ['user_id' => $userId, 'book_code' => $code],
                    ['is_read' => true]
                );
            }
        }

        return back();
    }

    public function toggleBookProgress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_code' => ['required', 'string', 'max:20'],
            'status' => ['nullable', 'in:read,want,none'],
            'is_read' => ['nullable', 'boolean'],
        ]);

        $userId = $request->user()->id;
        $status = $validated['status'] ?? (($validated['is_read'] ?? false) ? 'read' : 'none');

        if ($status === 'none') {
            UserBookProgress::where('user_id', $userId)
                ->where('book_code', $validated['book_code'])
                ->delete();
        } else {
            UserBookProgress::updateOrCreate(
                [
                    'user_id' => $userId,
                    'book_code' => $validated['book_code'],
                ],
                [
                    'is_read' => $status === 'read',
                ]
            );
        }

        return back();
    }

    public function author(): Response
    {
        $tributes = MemorialTribute::latest()->take(12)->get();

        return Inertia::render('Author/Index', [
            'tributes' => $tributes,
        ]);
    }

    public function storeTribute(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'fief_label' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        MemorialTribute::create([
            'user_id' => $request->user()?->id,
            'author_name' => $validated['author_name'],
            'fief_label' => $validated['fief_label'] ?: 'Feudo de Redmont',
            'location' => $validated['location'],
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Sua homenagem foi gravada com o Selo Real no Livro de Ouro.');
    }

    public function characters(): Response
    {
        return Inertia::render('Characters/Index');
    }

    public function downloads(): Response
    {
        return Inertia::render('Downloads/Index', [
            'resources' => DownloadResource::orderByDesc('downloads_count')->get(),
        ]);
    }

    public function trackDownload(DownloadResource $resource): RedirectResponse
    {
        $resource->increment('downloads_count');

        return back()->with('success', "Download iniciado: {$resource->title}");
    }
}
