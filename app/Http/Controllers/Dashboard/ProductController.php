<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;

use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index(): View
    {
        $products = Product::with('brand')->get();
        return view('dashboard.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create(): View
    {
        $brands = Brand::all();
        return view('dashboard.products.create', compact('brands'));
    }

    /**
     * Store a newly created product in storage
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'pro_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'available' => 'boolean',
            'brand_id' => 'required|exists:brands,id'
        ]);

        $data = $request->only(['pro_name', 'price', 'img', 'available', 'brand_id']);

        // Handle image upload
        if ($request->hasFile('img')) {
            $imagePath = $request->file('img')->store('products', 'public');
            $data['img'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product): View
    {
        return view('dashboard.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product): View
    {
        $brands = Brand::all();
        return view('dashboard.products.edit', compact('product', 'brands'));
    }

    /**
     * Update the specified product in storage
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'pro_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'available' => 'boolean',
            'brand_id' => 'required|exists:brands,id'
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('img')) {
            // Delete old image if exists
            if ($product->img) {
                Storage::disk('public')->delete($product->img);
            }
            $imagePath = $request->file('img')->store('products', 'public');
            $data['img'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from storage
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Delete image if exists
        if ($product->img) {
            Storage::disk('public')->delete($product->img);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }

    /**
     * Get products by brand
     */
    public function getByBrand(Brand $brand): View
    {
        $products = $brand->products;
        return view('products.by-brand', compact('products', 'brand'));
    }

    /**
     * Toggle product availability
     */
    public function toggleAvailability(Product $product): RedirectResponse
    {
        $product->update([
            'available' => !$product->available
        ]);

        $status = $product->available ? 'available' : 'unavailable';

        return redirect()->back()
            ->with('success', "Product is now {$status}!");
    }
}
