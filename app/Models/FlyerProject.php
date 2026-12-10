<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlyerProject extends Model
{
    protected $table = 'flyer_project';

    public $timestamps = true;

    protected $fillable = [
        'userId',
        'name',
        'projectType',
        'pageWidth',
        'pageHeight',
        'flyerHTML',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
