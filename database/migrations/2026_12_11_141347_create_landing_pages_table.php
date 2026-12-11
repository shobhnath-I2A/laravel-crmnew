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
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();
              // Basic details
            $table->string('name');
            $table->string('slug')->unique();

            // Banner details
            $table->string('banner')->nullable();
            $table->string('banner_heading')->nullable();
            $table->string('banner_sub_heading')->nullable();

            // Enquiry details
            $table->string('enquiry_heading')->nullable();
            $table->string('enquiry_sub_heading')->nullable();

            // Contact details
            $table->string('contact_number', 30)->nullable();
            $table->string('email_id')->nullable();
            $table->text('address')->nullable();

            // Page content
            $table->string('main_heading')->nullable();
            $table->longText('description')->nullable();

            // Lead source
            $table->unsignedBigInteger('lead_source')->nullable();

            // Social media
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('youtube')->nullable();
            $table->string('pinterest')->nullable();

            // SEO details
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keyword')->nullable();

            // Custom scripts
            $table->longText('header_script')->nullable();
            $table->longText('footer_script')->nullable();

            // Status
            $table->boolean('status')->default(true);

            // User tracking
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};
