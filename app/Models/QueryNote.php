<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueryNote extends Model
{
    protected $table = 'query_notes';

    protected $fillable = [
        'query_id',
        'details',
        'added_by',
        'date_added',
    ];

    protected $casts = [
        'date_added' => 'datetime',
    ];

    public function queryRecord()
    {
        return $this->belongsTo(Query::class, 'query_id');
    }

    public function author() { return $this->belongsTo(User::class, 'added_by'); }
}
