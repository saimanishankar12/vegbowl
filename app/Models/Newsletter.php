<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    protected $table='table_newsletter_form';
      protected $fillable = ['news_name', 'news_email', 'phone'];
}
