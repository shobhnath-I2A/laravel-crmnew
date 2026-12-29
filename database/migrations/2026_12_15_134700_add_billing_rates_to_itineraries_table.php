<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->decimal('cgst_percent', 5, 2)->default(9);
            $table->decimal('sgst_percent', 5, 2)->default(10);
            $table->decimal('igst_percent', 5, 2)->default(0);
            $table->decimal('tcs_percent', 5, 2)->default(10);
            $table->decimal('total_discount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->dropColumn([
                'cgst_percent',
                'sgst_percent',
                'igst_percent',
                'tcs_percent',
                'total_discount',
                'total_amount',
            ]);
        });
    }
};
