@extends('layouts.app')

@section('content')
<div class="px-4 py-4" style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); min-height: 100vh;">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-white m-0">
            <i class="fas fa-box-open me-2"></i> Products Inventory
        </h2>
        <a class="btn btn-lg text-white shadow" 
           style="background: linear-gradient(135deg, #00c6ff, #0072ff); border-radius: 50px;" 
           href="{{ route('products.create') }}">
            <i class="fas fa-plus"></i> Add Product
        </a>
    </div>

    {{-- Success Message --}}
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show shadow" role="alert" style="border-radius: 12px;">
            <i class="fas fa-check-circle me-1"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Futuristic Glass Card --}}
    <div class="shadow-lg p-4 rounded-4" 
         style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
        <div class="table-responsive">
            <table class="table align-middle table-borderless text-white">
                <thead style="background: rgba(255, 255, 255, 0.1);">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="hover-row">
                            <td class="fw-bold">{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="text-muted">{{ Str::limit($product->description, 50) }}</td>
                            <td class="text-end text-success fw-semibold">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td class="text-center">{{ $product->quantity }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a class="btn btn-sm btn-outline-info rounded-circle me-1" 
                                       href="{{ route('products.show', $product->id) }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-primary rounded-circle me-1" 
                                       href="{{ route('products.edit', $product->id) }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" 
                                                onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-box-open fa-2x mb-3"></i>
                                <p class="m-0">No products found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {!! $products->links('pagination::bootstrap-5') !!}
        </div>
    </div>
</div>

{{-- Styles --}}
<style>
    body {
        background-color: #0f2027;
    }
    .hover-row {
        transition: transform 0.2s ease, background-color 0.2s ease;
    }
    .hover-row:hover {
        transform: scale(1.01);
        background-color: rgba(255, 255, 255, 0.08) !important;
    }
    .table thead th {
        border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
    }
    .table tbody td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
</style>
@endsection
