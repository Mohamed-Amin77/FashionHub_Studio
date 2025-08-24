<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /** List products */
    public function index()
    {
        $products = Product::latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    /** Show create form */
    public function create()
    {
        return view('admin.products.create');
    }

    /** Persist new product */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required','string','max:255'],
            'slug'        => ['nullable','string','max:255','unique:products,slug'],
            'category'    => ['nullable','string','max:100'],
            'size'        => ['nullable','string','max:20'],
            'color'       => ['nullable','string','max:50'],
            'price'       => ['required','numeric','min:0'],
            'image'       => ['nullable','image','max:4096'], // 4MB
            'description' => ['nullable','string'],
        ]);

        // If slug missing, generate from name
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        // Ensure uniqueness if auto-generated slug already exists
        if (Product::where('slug', $data['slug'])->exists()) {
            $data['slug'] = Str::slug($data['name']).'-'.Str::random(6);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product created.');
    }

    /** Show single (optional in admin) */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /** Show edit form */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /** Update existing product */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required','string','max:255'],
            'slug'        => ['nullable','string','max:255','unique:products,slug,'.$product->id],
            'category'    => ['nullable','string','max:100'],
            'size'        => ['nullable','string','max:20'],
            'color'       => ['nullable','string','max:50'],
            'price'       => ['required','numeric','min:0'],
            'image'       => ['nullable','image','max:4096'],
            'description' => ['nullable','string'],
        ]);

        // Regenerate slug if empty
        if (empty($data['slug'])) {
            $candidate = Str::slug($data['name']);
            if (Product::where('slug', $candidate)->where('id','!=',$product->id)->exists()) {
                $candidate .= '-'.Str::random(6);
            }
            $data['slug'] = $candidate;
        }

        // New image? delete old one and store new
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product updated.');
    }

    /** Delete product */
    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product deleted.');
    }
}
