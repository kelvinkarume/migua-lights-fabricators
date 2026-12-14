<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'products',
        'total_price',
        'status',
        'payment_status',
        'checkout_request_id',
        'merchant_request_id',
        'mpesa_receipt_number',
        'result_code',
        'result_description',
        'callback_token_hash',
    ];

    protected $casts = [
        'products' => 'array',
        'total_price' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
