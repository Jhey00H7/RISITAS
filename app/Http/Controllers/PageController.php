<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    public function index()
    {
        $products = Product::active()->where('featured', true)->latest()->take(8)->get();
        $bestsellers = Product::active()->orderByDesc('views')->take(4)->get();
        $newProducts = Product::active()->latest()->take(4)->get();
        $promos = Product::active()->where('discount_percent', '>', 0)->latest()->take(4)->get();
        $categories = Category::active()->withCount('products')->orderBy('order')->get();
        return view('pages.index', compact('products', 'bestsellers', 'newProducts', 'promos', 'categories'));
    }

    public function about()
    {
        return view('pages.nosotros');
    }

    public function contact()
    {
        return view('pages.contacto');
    }

    public function sendContact(Request $request)
    {
        return redirect()->back()->with('success', 'Mensaje enviado correctamente.');
    }
}
