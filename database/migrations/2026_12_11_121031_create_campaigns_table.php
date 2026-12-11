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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            $table->string('campaign_name');
            $table->string('campaign_type')->default('email');

            $table->unsignedBigInteger('client_group_id')->nullable();
            $table->unsignedBigInteger('email_template_id')->nullable();
            $table->unsignedBigInteger('landing_page_id')->nullable();

            $table->string('subject')->nullable();
            $table->text('description')->nullable();

            $table->dateTime('start_date')->nullable();
            $table->dateTime('schedule_date')->nullable();

            $table->enum('status', [
                'draft',
                'scheduled',
                'running',
                'completed',
                'cancelled'
            ])->default('draft');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
