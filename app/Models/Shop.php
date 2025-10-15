<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $table = 'shop';

    protected $primaryKey = 'shop_id';

    protected $fillable = [
        'shop_name',
        'province',
        'city',
        'barangay',
        'shop_logo',
        'enable_direct_buy',
        'service_area',
        'shipping_fee',
        'payment_cod',
        'payment_gcash',
        'payment_maya',
        'payment_paypal',
    ];
}
