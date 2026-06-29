<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(8);

        $categories = Category::all();

        return view('user.dashboard', compact('products', 'categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | USER PRODUCTS PAGE
    |--------------------------------------------------------------------------
    */
    public function products()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();

        return view('user.products', compact('products', 'categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY FILTER
    |--------------------------------------------------------------------------
    */
    public function categoryProducts($id)
    {
        $products = Product::with('category')
            ->where('category_id', $id)
            ->latest()
            ->get();

        $categories = Category::all();

        return view('user.products', compact('products', 'categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCT DETAIL (CHECKOUT)
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('checkout', compact('product'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN CREATE PAGE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $categories = Category::all();

        return view('admin.create', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE PRODUCT (ADMIN)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required',
            'details'     => 'required',
            'price'       => 'required|numeric',
            'image'       => 'required|image'
        ]);

        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('products'), $imageName);

        Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'details'     => $request->details,
            'price'       => $request->price,
            'image'       => $imageName
        ]);

        return back()->with('success', 'Product added successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN EDIT PRODUCT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.edit', compact('product', 'categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN UPDATE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required',
            'details'     => 'required',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image'
        ]);

        $data = $request->only(['category_id', 'name', 'details', 'price']);

        // IMAGE UPDATE (optional)
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('products'), $imageName);

            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Product updated successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN DELETE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return back()->with('success', 'Product deleted successfully');
    }
}