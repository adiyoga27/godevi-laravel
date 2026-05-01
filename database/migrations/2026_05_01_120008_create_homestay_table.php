<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homestay', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('category_homestay');
            $table->foreignId('village_id')->nullable()->constrained('village_details')->nullOnDelete();
            $table->string('name', 191);
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('location')->nullable();
            $table->decimal('price_per_night', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->text('facilities')->nullable();
            $table->boolean('is_breakfast')->default(false);
            $table->text('additional_activities')->nullable();
            $table->string('owner_name', 100);
            $table->string('check_in_time', 20);
            $table->string('check_out_time', 20);
            $table->text('additional_notes')->nullable();
            $table->text('map_embed')->nullable();
            $table->decimal('map_lat', 10, 8)->nullable();
            $table->decimal('map_lng', 11, 8)->nullable();
            $table->integer('max_guests')->default(2);
            $table->string('default_img')->nullable();
            $table->boolean('is_active')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index(['is_active', 'village_id']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homestay');
    }
};
