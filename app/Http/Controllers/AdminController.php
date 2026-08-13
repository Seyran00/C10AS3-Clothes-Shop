<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $orders = Order::with('orderItems.product', 'user')->latest()->get();

        return view('admin.dashboard', compact('products', 'orders'));
    }
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'brand' => $request->brand,
            'price' => $request->price,
            'image' => $imagePath ? 'storage/' . $imagePath : 'images/default.jpg',
        ]);

        return redirect()->route('admin.dashboard')->with('success', __('Product created successfully!'));
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = 'storage/' . $imagePath;
        }

        $product->name = $request->name;
        $product->category_id = $request->category_id ?? $product->category_id;
        $product->brand = $request->brand;
        $product->price = $request->price;
        $product->save();

        return redirect()->route('admin.dashboard')->with('success', __('Product updated successfully!'));
    }
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', __('Product deleted successfully!'));
    }
}