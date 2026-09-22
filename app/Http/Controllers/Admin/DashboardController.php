<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ChatHistory;
use App\Models\Product;
use App\Services\OllamaService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(OllamaService $ollama): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'activeProductCount' => Product::where('is_active', true)->count(),
            'articleCount' => Article::count(),
            'publishedArticleCount' => Article::where('is_published', true)->count(),
            'chatHistoryCount' => ChatHistory::count(),
            'chatSessionCount' => ChatHistory::query()->distinct()->count('session_id'),
            'ollama' => $ollama->health(),
        ]);
    }
}
