<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display all products.
     */
    public function index(): View
    {
        $products = Product::with(['category', 'variants'])
            ->orderBy('name')
            ->paginate(10);

        return view('products.index', compact('products'));
    }
}
