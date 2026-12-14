<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'company_id',
        'collection',
        'disk',
        'path',
        'original_name',
        'file_name',
        'mime_type',
        'size',
        'custom_properties',
        'uploaded_by',
    ];

    protected $casts = [
        'custom_properties' => 'array',
    ];

    public function model()
    {
        return $this->morphTo();
    }
}
