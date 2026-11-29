@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Edit Brands
                <a href="{{ url('/admin/brands') }}" class="btn btn-danger float-end">Back</a>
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

            <form action="{{ route('brands.update', $brand->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="row">
                    <div class="col-md-12">
                        <label for="">Brand Name</label>
                        <input type="text" name="name" value="{{ $brand->name }}" class="form-control" />
                    </div>

                    <div class="col-md-6">
                        <label for="">Upload Image</label>
                        <input type="file" name="image" class="form-control">
                        @if ($brand->image)
                            <img src="{{ asset('uploads/brand/' . $brand->image) }}" width="100" height="100">
                        @else
                            No Image Uploaded
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="">Status</label>
                        <select class="form-control" name="is_active" id="statsu">
                            <option value="">__Select Status__</option>
                            <option value="1" {{ $brand->is_active == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $brand->is_active == 0 ? 'selected' : '' }}>In-Active</option>
                        </select>
                    </div>

                    <div class="col-md-12 text-end mt-2">
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection