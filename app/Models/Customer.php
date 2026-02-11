<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'address'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Total amount from all sales
    public function getTotalSalesAmountAttribute()
    {
        return $this->sales->sum('total_amount');
    }

    // Total payments received
    public function getTotalPaymentsAttribute()
    {
        return $this->payments->sum('amount');
    }

    // Remaining due
    public function getDueAmountAttribute()
    {
        return $this->total_sales_amount - $this->total_payments;
    }
}