<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;

class StockMovementController extends Controller
{
    public function create()
    {
        $products = Product::all();

        return view('stock-movements.create', compact('products'));
    }


public function index()
{
    $movements = \App\Models\StockMovement::with('product')
        ->latest()
        ->get();

    $totalMovements = \App\Models\StockMovement::count();

    $stockIn = \App\Models\StockMovement::where('type', 'in')->count();

    $stockOut = \App\Models\StockMovement::where('type', 'out')->count();

    $adjustments = \App\Models\StockMovement::where('type', 'adjustment')->count();

    return view('stock-movements.index', compact(
        'movements',
        'totalMovements',
        'stockIn',
        'stockOut',
        'adjustments'
    ));
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|not_in:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $product = Product::findOrFail($validated['product_id']);

            $product->recordStockMovement(
                $validated['type'],
                $validated['quantity'],
                $validated['notes'] ?? null
            );

            return redirect('/products')
                ->with('success', 'Stock movement recorded successfully.');

        } catch (InvalidArgumentException | RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => $e->getMessage()]);
        }
    }
}
