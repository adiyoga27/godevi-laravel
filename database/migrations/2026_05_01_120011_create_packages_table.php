<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('category_packages');
            $table->foreignId('village_id')->nullable()->constrained('village_details')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->string('name', 191);
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('itineraries')->nullable();
            $table->text('inclusion')->nullable();
            $table->text('exclusion')->nullable();
            $table->text('terms')->nullable();
            $table->string('duration')->nullable();
            $table->text('preparation')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->integer('min_persons')->default(1);
            $table->integer('max_persons')->nullable();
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
        Schema::dropIfExists('packages');
    }
};
