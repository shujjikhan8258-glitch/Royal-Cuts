<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'service',
        'booking_date',
        'booking_time',
        'message',
        'status',
        'payment_method',
        'branch_name',
        'barber_name',
        'seat_number',
    ];
}
