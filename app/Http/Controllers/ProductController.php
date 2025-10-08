<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('products.index', compact('products'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
        ]);
        
        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Sản phẩm đã được tạo!');
    }
    
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }
    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
        ]);
        
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Sản phẩm đã được cập nhật!');
    }
    
    // Bài tập 08: Query Builder
    public function expensiveProducts()
    {
        $products = Product::where('price', '>', 100000)->with('category')->get();
        return view('products.expensive', compact('products'));
    }
    
    public function categoriesWithProductCount()
    {
        $categories = Category::withCount('products')->get();
        return view('categories.with-count', compact('categories'));
    }
}
