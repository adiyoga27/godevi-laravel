<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homestay_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homestay_id')->constrained('homestay')->cascadeOnDelete();
            $table->string('lang', 5);
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('location')->nullable();
            $table->text('facilities')->nullable();
            $table->text('additional_activities')->nullable();
            $table->text('additional_notes')->nullable();
            $table->timestamps();

            $table->unique(['homestay_id', 'lang']);
            $table->index('homestay_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homestay_translations');
    }
};
