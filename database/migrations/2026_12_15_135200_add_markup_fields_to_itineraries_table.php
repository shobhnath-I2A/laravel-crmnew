<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->decimal('base_markup_percent', 5, 2)->default(0);
            $table->decimal('extra_markup', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('itineraries', function (Blueprint $table) {
            $table->dropColumn(['base_markup_percent', 'extra_markup']);
        });
    }
};
