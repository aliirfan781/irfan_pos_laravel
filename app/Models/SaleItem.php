<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    //
    use HasFactory;

    protected $fillable = ['sale_id', 'product_id', 'quantity', 'price', 'total'];

    // protected static function booted()
    // {
    //     // When a sale item is created, reduce stock
    //     static::created(function ($saleItem) {
    //         $product = $saleItem->product;
    //         $product->current_stock -= $saleItem->quantity;
    //         $product->save();
    //     });

    //     // When a sale item is updated, adjust stock
    //     static::updated(function ($saleItem) {
    //         $originalQty = $saleItem->getOriginal('quantity');
    //         $newQty = $saleItem->quantity;
    //         $diff = $newQty - $originalQty;

    //         $product = $saleItem->product;
    //         $product->current_stock -= $diff;
    //         $product->save();
    //     });

    //     // When a sale item is deleted, restore stock
    //     static::deleted(function ($saleItem) {
    //         $product = $saleItem->product;
    //         $product->current_stock += $saleItem->quantity;
    //         $product->save();
    //     });
    // }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
