<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class Product extends Model
{
    //
    protected $fillable = [
    'category_id',
    'name',
    'sku',
    'description',
    'price',
    'quantity'
];
    public function category()
{
    return $this->belongsTo(Category::class);
}
public function suppliers()
{
    return $this->belongsToMany(Supplier::class)
                ->withPivot('supply_price')
                ->withTimestamps();
}
public function stockMovements()
{
    return $this->hasMany(StockMovement::class);
}
public function recordStockMovement($type, $quantity, $notes = null)
{
    return DB::transaction(function () use ($type, $quantity, $notes) {

        $product = self::whereKey($this->id)
                       ->lockForUpdate()
                       ->firstOrFail();

        if (!in_array($type, ['in', 'out', 'adjustment'])) {
            throw new InvalidArgumentException('Invalid movement type.');
        }

        if ($quantity == 0) {
            throw new InvalidArgumentException('Quantity cannot be zero.');
        }

        if ($type === 'in' && $quantity < 0) {
            throw new InvalidArgumentException('Quantity must be positive.');
        }

        if ($type === 'out' && $quantity < 0) {
            throw new InvalidArgumentException('Quantity must be positive.');
        }

        if ($type === 'out' && $product->quantity < $quantity) {
            throw new RuntimeException('Insufficient stock.');
        }

        if ($type === 'in') {
            $product->quantity += $quantity;
        } elseif ($type === 'out') {
            $product->quantity -= $quantity;
        } else {
            $product->quantity += $quantity;
        }

        if ($product->quantity < 0) {
            throw new RuntimeException('Stock cannot be negative.');
        }

        $product->save();

        return $product->stockMovements()->create([
            'type' => $type,
            'quantity' => $quantity,
            'notes' => $notes
        ]);
    });
}
}
