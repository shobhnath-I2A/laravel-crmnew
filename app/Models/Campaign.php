<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'campaign_name',
        'campaign_type',
        'client_group_id',
        'email_template_id',
        'landing_page_id',
        'subject',
        'description',
        'start_date',
        'schedule_date',
        'status',
    ];

    public function clientGroup()
    {
        return $this->belongsTo(
            ClientGroup::class,
            'client_group_id'
        );
    }

    public function emailTemplate()
    {
        return $this->belongsTo(
            EmailTemplate::class,
            'email_template_id'
        );
    }

    public function landingPage()
    {
        return $this->belongsTo(
            LandingPage::class,
            'landing_page_id'
        );
    }
}
