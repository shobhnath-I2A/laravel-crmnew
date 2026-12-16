<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Query extends Model
{
    protected $fillable = [
        'mobile',
        'email',
        'submitName',
        'name',
        'querytype',
        'travelMonth',
        'origin',
        'destination',
        'startDate',
        'endDate',
        'adult',
        'child',
        'infant',
        'leadSource',
        'priorityStatus',
        'assignTo',
        'serviceId',
        'statusId',
        'details',
        'created_by',
        'lead_id'
    ];

    public function tasks()
    {
        return $this->hasMany(\App\Models\QueryTask::class, 'queryId', 'id');
    }
     public function emailLogs()
    {
        return $this->hasMany(EmailLog::class, 'query_id', 'id')
           ->orderBy('id', 'desc');
    }


    //  Origin relation
    public function originCity()
    {
        return $this->belongsTo(Destination::class, 'origin');
    }

    //  Destination relation
    public function destinationCity()
    {
        return $this->belongsTo(Destination::class, 'destination');
    }
    public function itineraries()
    {
        return $this->hasMany(Itinerary::class, 'queryId', 'id');
    }
    public function PackageDayItems()
    {
        return $this->hasMany(PackageDayItem::class, 'queryId', 'id');
    }
    public function status()
    {
        return $this->belongsTo(QueryStatus::class, 'statusId')->orderBy('sort_order', 'asc');
    }
    public function guests()
    {
        return $this->hasMany(QueryGuest::class);
    }
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assignTo');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }
    public function notes() { return $this->hasMany(QueryNote::class)->latest('id'); }
    public function history() { return $this->hasMany(QueryLog::class)->latest('id'); }
    public function invoice() { return $this->hasOne(QueryInvoice::class); }
    public function supplierBookings() { return $this->hasMany(QuerySupplierBooking::class); }
    public function vouchers() { return $this->hasMany(QueryVoucher::class); }
}
