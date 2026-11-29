@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Show Categories
                <a href="{{ url('/admin/categories') }}" class="btn btn-danger float-end">Back</a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-10">
                    <h4>Category Name: {{ $category->name }}</h4>
                    <h4>Category Description: {{ $category->description }}</h4>
                    <h4>Category Status: {{ $category->status == 0 ? 'Show' : 'Hide' }}</h4>
                    <h4>Category Name: {{ $category->popular == 1 ? 'Yes' : 'No' }}</h4>
                </div>
                <div class="col-md-2">
                    @if ($category->image)
                        <img src="{{ asset('uploads/category/' . $category->image) }}" width="100" height="100">
                    @else
                        No Image Uploaded
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection