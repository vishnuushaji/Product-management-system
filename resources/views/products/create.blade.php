@extends('layouts.app')

@section('content')
<div class="px-4 py-4" style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); min-height: 100vh;">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-white m-0">
            <i class="fas fa-plus-circle me-2"></i> Add New Product
        </h2>
        <a class="btn btn-lg text-white shadow" 
           style="background: linear-gradient(135deg, #ff6a00, #ee0979); border-radius: 50px;" 
           href="{{ route('products.index') }}">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow" style="border-radius: 12px;">
            <strong><i class="fas fa-exclamation-triangle"></i> Whoops!</strong> Please fix the following:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Glassmorphism Form Card --}}
    <div class="shadow-lg p-4 rounded-4" 
         style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="row">
                
                {{-- Product Name --}}
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label text-white fw-semibold">
                        <i class="fas fa-tag me-1"></i> Name
                    </label>
                    <input type="text" name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Product Name" value="{{ old('name') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Price --}}
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label text-white fw-semibold">
                        <i class="fas fa-dollar-sign me-1"></i> Price
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark text-white border-0">$</span>
                        <input type="number" name="price" 
                               class="form-control @error('price') is-invalid @enderror" 
                               placeholder="0.00" step="0.01" value="{{ old('price') }}">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label text-white fw-semibold">
                        <i class="fas fa-align-left me-1"></i> Description
                    </label>
                    <textarea name="description" rows="3" 
                              class="form-control @error('description') is-invalid @enderror" 
                              placeholder="Product Description">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Quantity --}}
                <div class="col-md-6 mb-3">
                    <label for="quantity" class="form-label text-white fw-semibold">
                        <i class="fas fa-cubes me-1"></i> Quantity
                    </label>
                    <input type="number" name="quantity" 
                           class="form-control @error('quantity') is-invalid @enderror" 
                           placeholder="0" value="{{ old('quantity') }}">
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="col-md-12 mt-3">
                    <button type="submit" 
                            class="btn btn-lg text-white shadow" 
                            style="background: linear-gradient(135deg, #00c6ff, #0072ff); border-radius: 50px;">
                        <i class="fas fa-save"></i> Submit
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Styles --}}
<style>
    body {
        background-color: #0f2027;
    }
    .form-control, .input-group-text {
        border-radius: 12px;
    }
    .form-control:focus {
        box-shadow: 0 0 10px rgba(0, 198, 255, 0.6);
        border-color: #00c6ff;
    }
</style>
@endsection
