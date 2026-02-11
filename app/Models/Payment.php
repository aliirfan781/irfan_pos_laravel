<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    //
    use HasFactory;

    protected $fillable = ['sale_id', 'customer_id', 'amount', 'method', 'reference'];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    protected static function booted()
    {
        static::created(function ($payment) {
            if ($payment->sale_id) {
                $sale = $payment->sale;
                $sale->paid_amount += $payment->amount;
                $sale->due_amount = $sale->total_amount - $sale->paid_amount;
                $sale->save();
            }
        });

        static::updated(function ($payment) {
            $originalAmount = $payment->getOriginal('amount');
            $diff = $payment->amount - $originalAmount;

            if ($payment->sale_id) {
                $sale = $payment->sale;
                $sale->paid_amount += $diff;
                $sale->due_amount = $sale->total_amount - $sale->paid_amount;
                $sale->save();
            }
        });

        static::deleted(function ($payment) {
            if ($payment->sale_id) {
                $sale = $payment->sale;
                $sale->paid_amount -= $payment->amount;
                $sale->due_amount = $sale->total_amount - $sale->paid_amount;
                $sale->save();
            }
        });
    }
}