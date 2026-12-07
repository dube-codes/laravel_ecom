@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Upload Product Images for "{{ $product->name }}"
                <a href="{{ url('/admin/products/' . $product->id . '/images') }}" class="btn btn-danger float-end"><i
                        class="fa fa-angle-left"></i>
                    Back
                </a>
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

            <form action="{{ url('admin/products/' . $product->id . '/images') }}" method="post"
                enctype="multipart/form-data">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-9">
                        <label for="product-images">Choose product images</label>
                        <input id="product-images" type="file" name="images[]" multiple
                            accept="image/png,image/jpeg,image/webp" class="form-control">
                        <div class="form-text">Select one or more PNG, JPG, JPEG, or WEBP images.</div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa fa-upload" aria-hidden="true"></i> Upload
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection