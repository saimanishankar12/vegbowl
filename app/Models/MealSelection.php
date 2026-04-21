<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealSelection extends Model

{
    protected $fillable = [
        'user_id',
        'week_number',
        'meal_date',
        'meal_item_id'
    ];

    public function item()
    {
        return $this->belongsTo(MealItem::class);
    }
}

