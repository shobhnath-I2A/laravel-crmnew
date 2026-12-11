<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LandingPage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'banner',
        'banner_heading',
        'banner_sub_heading',
        'enquiry_heading',
        'enquiry_sub_heading',
        'contact_number',
        'email_id',
        'address',
        'main_heading',
        'description',
        'lead_source',
        'facebook',
        'instagram',
        'twitter',
        'youtube',
        'pinterest',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'header_script',
        'footer_script',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function packages()
    {
        return $this->belongsToMany(
            Itinerary::class,
            'landing_page_packages',
            'landing_page_id',
            'itinerary_id'
        )->withTimestamps();
    }
}
