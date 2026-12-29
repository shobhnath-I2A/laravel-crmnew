<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'adult',
        'child',
        'notes',
        'package_theme_id',
        'show_website',
        'queryId',
        'website_cost',
        'website_validity',
        'show_in_popular',
        'show_in_special',
        'about_package',
        'total_days',
        'status',
        'accepted_hotel_option',
        'created_by',
        'cgst_percent',
        'sgst_percent',
        'igst_percent',
        'tcs_percent',
        'total_discount',
        'total_amount',
        'base_markup_percent',
        'extra_markup',
    ];

    protected $casts = [
        'public_share_enabled' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected $hidden = [
        'public_share_price_token',
        'public_share_no_price_token',
    ];

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'itinerary_destination')->withTimestamps();
    }

    // public function packages()
    // {
    //     return $this->hasMany(Package::class);
    // }
    public function packages()
    {
        return $this->hasMany(Package::class, 'itinerary_id');
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }

    public function packageTheme()
    {
        return $this->belongsTo(PackageTheme::class, 'package_theme_id');
    }

    public function queryData()
    {
        return $this->belongsTo(Query::class, 'queryId', 'id');
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Some installations retain the obsolete text column named destinations.
    // Keep its data intact while resolving the relationship used by the existing views.
    public function getDestinationsAttribute($value)
    {
        return $this->getRelationValue('destinations');
    }
    public function landingPages()
    {
        return $this->belongsToMany(
            LandingPage::class,
            'landing_page_packages',
            'itinerary_id',
            'landing_page_id'
        )->withTimestamps();
    }
}
