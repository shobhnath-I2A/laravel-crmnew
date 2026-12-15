<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyExpense extends Model
{
    protected $fillable = [
        'payment_type',
        'amount',
        'remark',
        'payment_date',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'status' => 'integer',
            'payment_type' => 'integer',
        ];
    }

    public function getExpenseTypeNameAttribute(): string
    {
        return config('company-expenses.types.'.$this->payment_type, 'N/A');
    }
}
