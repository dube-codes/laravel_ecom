<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandFormRequest;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::get();
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(BrandFormRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $imgExt = $file->getClientOriginalExtension();

            $filename = time() . '.' . $imgExt;
            $path = public_path('uploads/brand');
            File::ensureDirectoryExists($path);
            $file->move($path, $filename);

            $data['image'] = $filename;
        }

        Brand::create($data);

        return redirect('/admin/brands')->with('status', 'Brand Created.!');
    }

    public function show(Brand $brand)
    {
        return view('admin.brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(BrandFormRequest $request, Brand $brand)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imgExt = $file->getClientOriginalExtension();

            $filename = time() . '.' . $imgExt;
            $path = public_path('uploads/brand');
            File::ensureDirectoryExists($path);
            $file->move($path, $filename);

            if ($brand->image) {
                $oldImage = public_path('uploads/brand/' . $brand->image);
                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $data['image'] = $filename;
        }

        $brand->update($data);

        return redirect('/admin/brands')->with('status', 'Brand Updated.!');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        if (File::exists($brand->image)) {
            File::delete($brand->image);
        }

        $brand->delete();

        return redirect('/admin/brands')->with('status', 'Brand Deleted.!');
    }
}
