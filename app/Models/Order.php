<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'amount',
        'payment_method',
        'notification_channel',
        'status',
    ];
}
