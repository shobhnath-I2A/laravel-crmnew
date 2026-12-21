<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageTip extends Model
{
    protected $table = 'package_tips';

    protected $fillable = [
        'userCountry',
        'packageId',
        'title',
        'description',
        'iconset',
    ];
}
