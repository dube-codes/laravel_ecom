<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class FrontendController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $categories = Category::query()
            ->where('status', 0)
            ->orderByDesc('popular')
            ->orderBy('name')
            ->take(6)
            ->get();

        $products = Product::query()
            ->with(['category', 'images'])
            ->where('is_active', true)
            ->orderByDesc('is_trending')
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.index', compact('categories', 'products'));
    }
}
