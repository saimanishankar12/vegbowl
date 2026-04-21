<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealItem extends Model
{
    protected $fillable = [
        'meal_category_id',
        'name',
        'image',
        'is_active'
    ];

    public function category()
    {
        return $this->belongsTo(MealCategory::class);
    }
}
