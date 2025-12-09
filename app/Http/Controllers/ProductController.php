<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    $products = \App\Models\Product::latest()->get();

    return view('product', compact('products'));
   
}
    
    public function show($slug)
    {
        $product = \App\Models\Product::where('slug', $slug)->firstOrFail();
        return view('product.show', compact('product'));
    }
}