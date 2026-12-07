<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductImageController extends Controller
{
    public function index($productId)
    {
        $product = Product::findOrFail($productId);

        $productImages = ProductImage::where('product_id', $product->id)->get();
        return view('admin.products.images.index', compact('productImages', 'product'));
    }

    public function create($productId)
    {
        $product = Product::findOrFail($productId);

        return view('admin.products.images.create', compact('product'));
    }

    public function store(Request $request, $productId)
    {
        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:png,jpg,jpeg,webp',
        ]);

        $product = Product::findOrFail($productId);
        $imageData = [];
        if ($files = $request->file('images')) {
            foreach ($files as $key => $file) {
                $ext = $file->getClientOriginalExtension();
                $filename = $key . '_' . time() . '' . $ext;

                $path = public_path('uploads/product-images/');
                File::ensureDirectoryExists($path);

                $file->move($path, $filename);

                $imageData[] = [
                    'product_id' => $product->id,
                    'image' => $filename
                ];
            }
        }

        ProductImage::insert($imageData);

        return redirect('admin/products/' . $productId . '/images')->with('status', 'Images uploaded');
    }

    public function destroy($productId, $imageId)
    {
        $product = Product::findOrFail($productId);

        $productImage = ProductImage::where('product_id', $product->id)->findOrFail($imageId);
        $imagePath = public_path('uploads/product-images/' . basename($productImage->image));

        if (File::exists($imagePath) && !File::delete($imagePath)) {
            abort(500, 'Unable to delete the product image file.');
        }

        $productImage->delete();

        return redirect('admin/products/' . $productId . '/images')->with('status', 'Image Deleted.!');
    }
}
