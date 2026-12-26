<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all()->map(function ($cat) {
            return (object)[
                'id' => $cat->id,
                'name' => $cat->name,
                'description' => $cat->description,
                'image' => $cat->image_url ?: 'images/collections/deep-sea.png',
            ];
        });

        return view('categories.index', compact('categories'));
    }
}
