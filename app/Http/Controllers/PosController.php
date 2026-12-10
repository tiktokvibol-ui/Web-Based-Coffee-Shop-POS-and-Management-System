<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::with([
            'category',

            'variants' => function ($query) {
                $query->where('is_available', true);
            },

            'modifierGroups' => function ($query) {
                $query->where('is_active', true)
                    ->with([
                        'modifiers' => function ($modifierQuery) {
                            $modifierQuery->where('is_available', true);
                        },
                    ]);
            },
        ])
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('pos.index', compact(
            'categories',
            'products'
        ));
    }
}
