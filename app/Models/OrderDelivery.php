<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'receiver_name',
        'receiver_phone',
        'delivery_address',
        'delivery_datetime',
        'delivery_status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
