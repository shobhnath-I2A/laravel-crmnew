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
        /**
         * Default Media Collection Mapping
         *
         * Module     | model_type                  | collection
         * -----------|-----------------------------|----------------------
         * Query      | App\Models\Query            | traveller_documents
         * Query      | App\Models\Query            | passport
         * Proposal   | App\Models\Proposal         | proposal_files
         * Supplier   | App\Models\Supplier         | supplier_documents
         * Voucher    | App\Models\Voucher          | vouchers
         * Invoice    | App\Models\Invoice          | invoices
         * User       | App\Models\User             | profile
         */
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            // Company / tenant
            $table->unsignedBigInteger('company_id')->nullable()->index();

            // Polymorphic relationship
            $table->morphs('model');

            // File information
            $table->string('collection')->default('general');
            $table->string('disk')->default('private');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('file_name')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('size')->default(0);

            // Optional metadata
            $table->json('custom_properties')->nullable();

            // Uploaded by
            $table->unsignedBigInteger('uploaded_by')->nullable();

            $table->timestamps();

            // Useful indexes
            $table->index(
                ['company_id', 'collection'],
                'media_company_collection_index'
            );

            $table->index('uploaded_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
