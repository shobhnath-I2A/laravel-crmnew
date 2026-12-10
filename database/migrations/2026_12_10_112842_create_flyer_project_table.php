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
        Schema::create('flyer_project', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('userId')->default(0);
            $table->string('name')->nullable();
            $table->string('projectType')->nullable();
            $table->string('pageWidth')->nullable();
            $table->string('pageHeight')->nullable();
            $table->longText('flyerHTML')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flyer_project');
    }
};
