<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealOrder extends Model
{
   protected $fillable = [
    'user_id',
    'start_date',
    'total_days',
    'amount',
    'taste_preference',
    'status'
];



    public function items()
    {
        return $this->hasMany(MealOrderItem::class);
    }
}
