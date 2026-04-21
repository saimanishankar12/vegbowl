<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealOrderItem extends Model
{
    protected $fillable = [
        'meal_order_id',
        'meal_item_id',
        'meal_date'
    ];
}
