<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $primaryKey = 'shipment_id';

    protected $fillable = [
        'order_id',
        'courier',
        'tracking_number',
        'expected_delivery_date',
        'shipped_at',
        'delivered_at',
        'status',
    ];

    protected $dates = [
        'expected_delivery_date',
        'shipped_at',
        'delivered_at',
        'created_at',
        'updated_at',
    ];
    
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}
