<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['category_id', 'name','display_order','is_active'];

    public function category()
    {
        return $this->belongsTo(MenuCategory::class);
    }
}