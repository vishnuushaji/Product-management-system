@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Product Details</h2>
            <a class="btn btn-secondary" href="{{ route('products.index') }}">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>ID:</strong>
                    <p class="text-muted">{{ $product->id }}</p>
                </div>
                <div class="mb-3">
                    <strong>Name:</strong>
                    <p class="text-muted">{{ $product->name }}</p>
                </div>
                <div class="mb-3">
                    <strong>Price:</strong>
                    <p class="text-muted">${{ number_format($product->price, 2) }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>Quantity:</strong>
                    <p class="text-muted">{{ $product->quantity }}</p>
                </div>
                                <div class="mb-3">
                    <strong>Created At:</strong>
                    <p class="text-muted">{{ $product->created_at->format('F d, Y h:i A') }}</p>
                </div>
                <div class="mb-3">
                    <strong>Last Updated:</strong>
                    <p class="text-muted">{{ $product->updated_at->format('F d, Y h:i A') }}</p>
                </div>
            </div>
            <div class="col-md-12">
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="text-muted">{{ $product->description ?: 'No description available' }}</p>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <a class="btn btn-primary" href="{{ route('products.edit', $product->id) }}">
                <i class="fas fa-edit"></i> Edit Product
            </a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                    <i class="fas fa-trash"></i> Delete Product
                </button>
            </form>
        </div>
    </div>
</div>
@endsection