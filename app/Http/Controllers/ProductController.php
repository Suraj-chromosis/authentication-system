<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class ProductController extends Controller
{

    public function test() {
        return response()->json(['message' => 'API is working!']);
    }

    // Show create form
    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'sku'          => 'required|string|max:50|unique:products,sku',
            'status'       => 'required|in:active,inactive',
            'image.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $product = Product::create([
            'product_name' => $validated['product_name'],
            'price'        => $validated['price'],
            'sku'          => $validated['sku'],
            'status'       => $validated['status'],
        ]);

        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $file) {

                // Create Intervention Image instance
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file);

                // Optional: resize if too large (for further compression)
                // $image->resize(1000, null);

                // Save compressed image to storage
                $path = 'products/' . time() . '_' . $file->getClientOriginalName();
                $image->save(storage_path('app/public/' . $path), quality: 50);

                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }


    // Display products
    public function index(  )
    {
        $products = Product::with('images')->get();
        return view('products.display', compact('products'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'sku'          => 'required|string|max:100|unique:products,sku,' . $product->id,
            'status'       => 'required|in:active,inactive',
            'image.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $product->update([
            'product_name' => $validated['product_name'],
            'price'        => $validated['price'],
            'sku'          => $validated['sku'],
            'status'       => $validated['status'],
        ]);

        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $file) {
                // Create Intervention Image instance
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file);

                // Save compressed image to storage
                $path = 'products/' . time() . '_' . $file->getClientOriginalName();
                $image->save(storage_path('app/public/' . $path), quality: 50);

                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function edit(Product $product)
    {
        $product->load('images');
        return view('products.update', compact('product'));
    }

    // Delete product
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');

    }


    public function deleteImage(Product $product, $imageId)
    {
        $image = $product->images()->where('id', $imageId)->firstOrFail();

        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json(['success' => true]);
    }

}

