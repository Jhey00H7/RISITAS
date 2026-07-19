<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search filter
        if ($search = $request->query('search')) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($category = $request->query('category')) {
            $query->where('category_id', $category);
        }

        // Sort
        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'oldest' => $query->oldest('created_at'),
            'title' => $query->orderBy('title', 'asc'),
            'price-low' => $query->orderBy('price', 'asc'),
            'price-high' => $query->orderBy('price', 'desc'),
            'stock' => $query->orderBy('stock', 'desc'),
            default => $query->latest('created_at'),
        };

        $products = $query->paginate(15);
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'long_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|unique:products',
            'publisher' => 'nullable|string|max:255',
            'pages' => 'nullable|integer|min:1',
            'publication_year' => 'nullable|digits:4',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'featured' => 'nullable|boolean',
            'active' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug($validated['title']) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('products', $filename, 'public');
            $validated['image'] = $path;
        }

        // Generate slug
        $validated['slug'] = Str::slug($validated['title']);

        // Ensure boolean fields
        $validated['featured'] = $request->has('featured');
        $validated['active'] = $request->has('active');

        Product::create($validated);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $producto)
    {
        return view('admin.products.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $producto)
    {
        $categories = Category::where('active', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('producto', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $producto)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'long_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|unique:products,isbn,' . $producto->id,
            'publisher' => 'nullable|string|max:255',
            'pages' => 'nullable|integer|min:1',
            'publication_year' => 'nullable|digits:4',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'featured' => 'nullable|boolean',
            'active' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($producto->image && file_exists(storage_path('app/public/' . $producto->image))) {
                unlink(storage_path('app/public/' . $producto->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::slug($validated['title']) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('products', $filename, 'public');
            $validated['image'] = $path;
        }

        // Update slug if title changed
        if ($validated['title'] !== $producto->title) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Ensure boolean fields
        $validated['featured'] = $request->has('featured');
        $validated['active'] = $request->has('active');

        $producto->update($validated);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $producto)
    {
        // Delete image if exists
        if ($producto->image && file_exists(storage_path('app/public/' . $producto->image))) {
            unlink(storage_path('app/public/' . $producto->image));
        }

        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
