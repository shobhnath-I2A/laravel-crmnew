<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('payment_type');
            $table->decimal('amount', 12, 2);
            $table->text('remark')->nullable();
            $table->date('payment_date');
            $table->unsignedTinyInteger('status')->default(2);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['payment_date', 'status']);
            $table->index('payment_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_expenses');
    }
};
