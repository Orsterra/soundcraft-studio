<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $allCategories = Category::all();
        $selectedCategory = $request->query('category');
        $search = $request->query('search');
        $maxPrice = $request->query('max_price');

        $categories = Category::when($selectedCategory, function ($query) use ($selectedCategory) {
                $query->where('slug', $selectedCategory);
            })
            ->with(['services' => function ($query) use ($search, $maxPrice) {
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', '%' . $search . '%')
                          ->orWhere('description', 'like', '%' . $search . '%');
                    });
                }

                if ($maxPrice) {
                    $query->where('base_price', '<=', (float) $maxPrice);
                }
            }])
            ->get()
            ->filter(fn ($category) => $category->services->isNotEmpty());

        return view('welcome', compact(
            'categories',
            'allCategories',
            'selectedCategory',
            'search',
            'maxPrice'
        ));
    }

    public function showService(Service $service)
    {
        return view('services.show', compact('service'));
    }
}