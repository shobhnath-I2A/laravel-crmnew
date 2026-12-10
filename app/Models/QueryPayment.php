<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class QueryPayment extends Model
{
    protected $fillable = ['query_id','query_invoice_id','request_key','amount_minor','reference','method','paid_on','receipt_path','created_by','voided_at','voided_by','void_reason'];
    protected $casts = ['paid_on' => 'date', 'voided_at' => 'datetime'];

    public function queryRecord()
    {
        return $this->belongsTo(Query::class, 'query_id');
    }

    public function invoice()
    {
        return $this->belongsTo(QueryInvoice::class, 'query_invoice_id');
    }
}
