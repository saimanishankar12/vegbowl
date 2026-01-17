<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorporateCatering extends Model
{
    protected $table='corporate_catering';
    protected $fillable=[ 'names',
    'email',
    'phone',
    'date',
    'time',
    'price_range',
    'quantity'];
}
