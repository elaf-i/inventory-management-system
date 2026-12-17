
@extends('layouts.app')

@section('title', 'Stock History - InventoryPro')
@section('page-title', 'Stock Movement History')

@section('content')

<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Total Movements</div>
            <h2 class="fw-bold">{{ $totalMovements }}</h2>
            <i class="bi bi-arrow-left-right text-primary fs-3"></i>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Stock In</div>
            <h2 class="fw-bold">{{ $stockIn }}</h2>
            <i class="bi bi-box-arrow-in-down text-success fs-3"></i>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Stock Out</div>
            <h2 class="fw-bold">{{ $stockOut }}</h2>
            <i class="bi bi-box-arrow-up text-danger fs-3"></i>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="content-card">
            <div class="text-muted mb-2">Adjustments</div>
            <h2 class="fw-bold">{{ $adjustments }}</h2>
            <i class="bi bi-sliders text-warning fs-3"></i>
        </div>
    </div>

</div>

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Stock Movement History</h5>
            <p class="text-muted mb-0">Track all inventory transactions.</p>
        </div>

        <a href="/stock-movements/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Record Movement
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Notes</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->id }}</td>
                        <td>{{ $movement->product->name }}</td>

                        <td>
                            @if($movement->type === 'in')
                                <span class="badge bg-success">Stock In</span>
                            @elseif($movement->type === 'out')
                                <span class="badge bg-danger">Stock Out</span>
                            @else
                                <span class="badge bg-warning text-dark">Adjustment</span>
                            @endif
                        </td>

                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                        <td>{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No stock movements found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
