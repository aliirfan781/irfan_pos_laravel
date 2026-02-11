<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'invoice_no',
        'sale_date',
        'sub_total',
        'discount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_method'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}