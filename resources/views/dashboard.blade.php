
@extends('layouts.app')

@section('title', 'Dashboard - InventoryPro')
@section('page-title', 'Dashboard')

@section('content')

<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Total Products</div>
            <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
            <i class="bi bi-box text-primary fs-3"></i>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Total Categories</div>
            <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
            <i class="bi bi-grid text-success fs-3"></i>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Total Stock</div>
            <h2 class="fw-bold mb-0">{{ $totalStock }}</h2>
            <i class="bi bi-archive text-warning fs-3"></i>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Low Stock Products</div>
            <h2 class="fw-bold mb-0">{{ $lowStockProducts->count() }}</h2>
            <i class="bi bi-exclamation-triangle text-danger fs-3"></i>
        </div>
    </div>

</div>

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Low Stock Products</h5>
        <a href="/products" class="btn btn-outline-primary btn-sm">
            View All Products
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product Name</th>
                    <th>SKU</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lowStockProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            <span class="badge bg-danger">Low Stock</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No low stock products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
