
@extends('layouts.app')

@section('title', 'Stock Movement - InventoryPro')
@section('page-title', 'Stock Movement')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-2">Record Stock Movement</h5>
    <p class="text-muted mb-4">Add, remove or adjust product stock.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/stock-movements" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Product</label>
                <select name="product_id" class="form-select" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->sku }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Movement Type</label>
                <select name="type" class="form-select" required>
                    <option value="">Select Type</option>
                    <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stock In</option>
                    <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stock Out</option>
                    <option value="adjustment" {{ old('type') == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control"
                       value="{{ old('quantity') }}" required>
                <small class="text-muted">
                    For Adjustment, use a negative number to reduce stock.
                </small>
            </div>

            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control"
                          rows="3">{{ old('notes') }}</textarea>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Record Movement
            </button>

            <a href="/products" class="btn btn-light ms-2">Cancel</a>
        </div>

    </form>

</div>

@endsection
