<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->string('lang', 5);
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('itineraries')->nullable();
            $table->text('inclusion')->nullable();
            $table->text('exclusion')->nullable();
            $table->text('terms')->nullable();
            $table->text('preparation')->nullable();
            $table->timestamps();

            $table->unique(['package_id', 'lang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_translations');
    }
};
