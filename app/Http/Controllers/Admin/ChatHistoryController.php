<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatHistoryController extends Controller
{
    /**
     * List chat sessions.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $sessions = ChatHistory::query()
            ->select('session_id')
            ->selectRaw('COUNT(*) as message_count')
            ->selectRaw('MAX(id) as last_id')
            ->selectRaw('MAX(created_at) as last_message_at')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';

                return $query->where(function ($q) use ($like) {
                    $q->where('session_id', 'like', $like)
                        ->orWhere('user_message', 'like', $like);
                });
            })
            ->groupBy('session_id')
            ->orderByDesc('last_message_at')
            ->paginate(15)
            ->withQueryString();

        $lastIds = $sessions->pluck('last_id')->filter();
        $lastMessages = ChatHistory::whereIn('id', $lastIds)->get()->keyBy('id');

        return view('admin.chat-histories.index', compact('sessions', 'lastMessages', 'search'));
    }

    /**
     * Show the messages of a chat session.
     */
    public function show(string $session): View
    {
        $histories = ChatHistory::where('session_id', $session)->oldest()->get();

        abort_if($histories->isEmpty(), 404, 'Sesi chat tidak ditemukan.');

        return view('admin.chat-histories.show', compact('session', 'histories'));
    }

    /**
     * Delete an entire chat session.
     */
    public function destroy(string $session): RedirectResponse
    {
        ChatHistory::where('session_id', $session)->delete();

        return redirect()
            ->route('admin.chat-histories.index')
            ->with('success', 'Riwayat chat sesi '.$session.' berhasil dihapus.');
    }
}
