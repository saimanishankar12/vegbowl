<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealCategory extends Model
{
    protected $fillable = [
        'name',
        'max_items',
        'is_optional'
    ];

    public function items()
    {
        return $this->hasMany(MealItem::class)
                    ->where('is_active', 1);
    }
}
