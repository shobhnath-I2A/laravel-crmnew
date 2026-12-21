
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_tips', function (Blueprint $table) {
            $table->id();

            $table->string('user_country')->nullable();
            $table->unsignedBigInteger('package_id')->nullable();

            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('icon_set')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_tips');
    }
};
