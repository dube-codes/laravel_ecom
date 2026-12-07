@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Edit Product
                <a href="{{ url('admin/products') }}" class="btn btn-danger float-end"><i class="fa fa-angle-left"></i>
                    Back</a>
            </div>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="">Category</label>
                        <select class="form-control" name="category_id" id="statsu">
                            <option value="">__Select Category__</option>
                            @foreach ($categories as $cate)
                                <option value="{{ $cate->id }}" {{ $cate->id == $product->category_id ? 'selected' : '' }}>
                                    {{ $cate->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Brands</label>
                        <select class="form-control" name="brand_id" id="statsu">
                            <option value="">__Select Brands__</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ $brand->id == $product->brand_id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-2">
                        <label for="">Product Name</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="form-control" />
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Small Desciption</label>
                        <textarea type="text" name="small_description" class="form-control"
                            rows="3">{!! $product->small_description !!}</textarea>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Desciption</label>
                        <textarea type="text" name="description" class="form-control"
                            rows="3">{!! $product->description !!}</textarea>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">Product Original Price</label>
                        <input type="number" name="original_price" value="{{ $product->original_price }}"
                            class="form-control" />
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">Product Selling Price</label>
                        <input type="number" name="selling_price" value="{{ $product->selling_price }}"
                            class="form-control" />
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">Product Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" />
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Upload Image</label>
                        <input type="file" name="image" class="form-control">
                        @if ($product->image)
                            <img src="{{ asset('uploads/product/' . $product->image) }}" width="100" height="100">
                        @else
                            No Image Uploaded
                        @endif
                    </div>

                    <div class="col-md-3 mb-2">
                        <label for="">Is-Trending</label>
                        <select class="form-control" name="is_trending" id="statsu">
                            <option value="">__Select__</option>
                            <option value="1" {{ $product->is_trending == 1 ? 'selected' : '' }}>Trending</option>
                            <option value="0" {{ $product->is_trending == 0 ? 'selected' : '' }}>Not-Trending</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label for="">Is-Active</label>
                        <select class="form-control" name="is_active" id="statsu">
                            <option value="">__Select__</option>
                            <option value="1" {{ $product->is_active == 1 ? 'selected' : '' }}>Is-Active</option>
                            <option value="0" {{ $product->is_active == 0 ? 'selected' : '' }}>In-Active</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-4">
                        <h4>SEO Details:-</h4>
                    </div>

                    <div class="col-md-12 mb-2">
                        <label for="">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ $product->meta_title }}" class="form-control" />
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Meta Desciption</label>
                        <textarea type="text" name="meta_description" class="form-control"
                            rows="3">{!! $product->meta_description !!}</textarea>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Meta Keyword</label>
                        <textarea type="text" name="meta_keyword" class="form-control"
                            rows="3">{!! $product->meta_keyword !!}</textarea>
                    </div>


                    <div class="col-md-12 text-end mt-2">
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection