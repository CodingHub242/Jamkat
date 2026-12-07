<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()
            ->with('category')
            ->where('type', 'physical');

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $categoryIds = $category->children->pluck('id')->push($category->id);
            $query->whereIn('category_id', $categoryIds);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'newest' => $query->latest(),
                'featured' => $query->where('is_featured', true)->latest(),
                default => $query->latest(),
            };
        } else {
            $query->orderBy('is_featured', 'desc')->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->root()->with('children')->orderBy('sort_order')->get();

        return view('pages.shop', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        if (!$product->is_active || $product->type !== 'physical') {
            abort(404);
        }

        $relatedProducts = Product::active()
            ->where('type', 'physical')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('pages.product-detail', compact('product', 'relatedProducts'));
    }
}