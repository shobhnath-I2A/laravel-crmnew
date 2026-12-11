<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('landing_page_packages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('landing_page_id')
                ->constrained('landing_pages')
                ->cascadeOnDelete();

            // Change itineraries if your actual package table has another name
            $table->unsignedBigInteger('itinerary_id');

            $table->timestamps();

            $table->unique(['landing_page_id', 'itinerary_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_page_packages');
    }
};
