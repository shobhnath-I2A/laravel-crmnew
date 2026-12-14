<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Model;

class WebsiteDestination extends Model
{
  protected $table = 'website_about_destinations';

    protected $fillable = [
        'destination_id',
        'title',
        'description',
        'image',
        'status',
    ];
}
