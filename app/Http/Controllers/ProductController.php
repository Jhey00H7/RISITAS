<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->active();

        if ($search = trim($request->query('q', ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($categories = $request->query('category')) {
            $query->whereHas('category', function ($builder) use ($categories) {
                $builder->whereIn('slug', (array) $categories);
            });
        }

        if ($priceRange = $request->query('price')) {
            match ($priceRange) {
                '0-50' => $query->whereBetween('price', [0, 50]),
                '50-100' => $query->whereBetween('price', [50, 100]),
                '100-200' => $query->whereBetween('price', [100, 200]),
                '200+' => $query->where('price', '>=', 200),
                default => null,
            };
        }

        if ($availability = $request->query('availability')) {
            $query->where(function ($builder) use ($availability) {
                $availability = (array) $availability;

                if (in_array('in-stock', $availability, true)) {
                    $builder->where('stock', '>', 0);
                }

                if (in_array('pre-order', $availability, true)) {
                    $builder->orWhere('stock', '<=', 0);
                }
            });
        }

        $sort = $request->query('sort', 'relevancia');
        match ($sort) {
            'popular' => $query->orderBy('views', 'desc'),
            'precio-asc' => $query->orderBy('price', 'asc'),
            'precio-desc' => $query->orderBy('price', 'desc'),
            'nuevos' => $query->latest('created_at'),
            'rating' => $query->orderBy('rating', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(24)->withQueryString();
        $categories = Category::active()->orderBy('order')->get();

        return view('pages.productos', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('pages.producto-detalle', compact('product'));
    }
}
