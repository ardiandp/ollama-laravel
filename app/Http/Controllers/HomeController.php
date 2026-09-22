<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the landing page with featured products, articles, and chat widget.
     */
    public function index(): View
    {
        return view('home.index', [
            'products' => Product::where('is_active', true)->latest()->limit(8)->get(),
            'articles' => Article::where('is_published', true)->latest()->limit(3)->get(),
        ]);
    }

    /**
     * List all active products.
     */
    public function products(): View
    {
        return view('home.products', [
            'products' => Product::where('is_active', true)->latest()->paginate(12),
        ]);
    }

    /**
     * List all published articles.
     */
    public function articles(): View
    {
        return view('home.articles', [
            'articles' => Article::where('is_published', true)->latest()->paginate(12),
        ]);
    }
}
