<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCatering extends Model
{
    protected $table='event_catering';
     protected $fillable = [
    'event_name',
    'event_email',
    'event_phone',
    'event_type',
    'event_date',
    'event_time',
    'event_price_range',
    'event_quantity',
];
}
