@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Show Brands
                <a href="{{ url('/admin/brands') }}" class="btn btn-danger float-end">Back</a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-10">
                    <h4>Brands Name: {{ $brand->name }}</h4>
                    <h4>Brands Status: {{ $brand->is_active == 0 ? 'In-Active' : 'Active' }}</h4>
                </div>
                <div class="col-md-2">
                    @if ($brand->image)
                        <img src="{{ asset('uploads/brand/' . $brand->image) }}" width="100" height="100">
                    @else
                        No Image Uploaded
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection