@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Add Products
                <a href="{{ url('/admin/products') }}" class="btn btn-danger float-end"><i class="fa fa-angle-left"></i>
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

            <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="">Category</label>
                        <select class="form-control" name="category_id" id="statsu">
                            <option value="">__Select Category__</option>
                            @foreach ($categories as $cate)
                                <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Brands</label>
                        <select class="form-control" name="brand_id" id="statsu">
                            <option value="">__Select Brands__</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-2">
                        <label for="">Product Name</label>
                        <input type="text" name="name" class="form-control" />
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Small Desciption</label>
                        <textarea type="text" name="small_description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Desciption</label>
                        <textarea type="text" name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">Product Original Price</label>
                        <input type="number" name="original_price" class="form-control" />
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">Product Selling Price</label>
                        <input type="number" name="selling_price" class="form-control" />
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">Product Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="0" />
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="">Upload Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label for="">Is-Trending</label>
                        <select class="form-control" name="is_trending" id="statsu">
                            <option value="">__Select__</option>
                            <option value="1">Trending</option>
                            <option value="0">Not-Trending</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label for="">Is-Active</label>
                        <select class="form-control" name="is_active" id="statsu">
                            <option value="">__Select__</option>
                            <option value="1">Is-Active</option>
                            <option value="0">In-Active</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-4">
                        <h4>SEO Details:-</h4>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label for="">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" />
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="">Meta Desciption</label>
                        <textarea type="text" name="meta_description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="">Meta Keyword</label>
                        <textarea type="text" name="meta_keyword" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-12 text-end mt-2">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection