
@extends('layouts.app')

@section('title', 'Add Product - InventoryPro')
@section('page-title', 'Add New Product')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold">Add New Product</h5>
        <p class="text-muted mb-0">Enter the product information below.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/products" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" class="form-control"
                       value="{{ old('sku') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" min="0"
                       name="price" class="form-control"
                       value="{{ old('price') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Quantity</label>
                <input type="number" min="0" name="quantity"
                       class="form-control" value="{{ old('quantity') }}" required>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"
                          rows="3">{{ old('description') }}</textarea>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Save Product
            </button>

            <a href="/products" class="btn btn-light ms-2">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
