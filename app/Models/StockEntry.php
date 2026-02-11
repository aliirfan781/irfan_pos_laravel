<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockEntry extends Model
{
    //
    protected $fillable = [
        'product_id',
        'quantity_added',
        'cost_price',
        'remaining_quantity',
        'reference',
        'entry_date',
        'note',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        // When new stock is added
        static::created(function ($entry) {
            $entry->product->increment('current_stock', $entry->quantity_added);
        });

        // Prevent changing quantity after creation (VERY IMPORTANT)
        static::updating(function ($entry) {
            if ($entry->isDirty('quantity_added')) {
                throw new \Exception('Editing stock quantity is not allowed.');
            }
        });

        // Prevent deleting stock that has been partially sold
        static::deleting(function ($entry) {
            if ($entry->remaining_quantity < $entry->quantity_added) {
                throw new \Exception('Cannot delete stock entry with sold items.');
            }

            $entry->product->decrement('current_stock', $entry->quantity_added);
        });
    }
}
