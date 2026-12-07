<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductFormRequest;
use App\Http\Requests\Product\UpdateProductFormRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class Productontroller extends Controller
{
    public function index()
    {
        $products = Product::get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::get();
        $brands = Brand::get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(CreateProductFormRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $imgExt = $file->getClientOriginalExtension();

            $filename = time() . '.' . $imgExt;
            $path = public_path('uploads/product');
            File::ensureDirectoryExists($path);
            $file->move($path, $filename);

            $data['image'] = $filename;
        }

        Product::create($data);

        return redirect('/admin/products')->with('status', 'Product Created.!');
    }

    // public function show(Product $product)
    // {
    //     return view('admin.products.show', compact('product'));
    // }

    public function edit(Product $product)
    {
        $categories = Category::get();
        $brands = Brand::get();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(UpdateProductFormRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imgExt = $file->getClientOriginalExtension();

            $filename = time() . '.' . $imgExt;
            $path = public_path('uploads/product');
            File::ensureDirectoryExists($path);
            $file->move($path, $filename);

            if ($product->image) {
                $oldImage = public_path('uploads/product/' . $product->image);
                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $data['image'] = $filename;
        }

        $product->update($data);

        return redirect('/admin/products')->with('status', 'Products Updated.!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if (File::exists($product->image)) {
            File::delete($product->image);
        }
        $product->delete();

        return redirect('/admin/products')->with('status', 'Product Deleted.!');
    }
}
