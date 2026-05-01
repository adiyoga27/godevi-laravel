<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('category_events');
            $table->foreignId('village_id')->nullable()->constrained('village_details')->nullOnDelete();
            $table->string('name', 191);
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->text('location');
            $table->dateTime('date_event');
            $table->dateTime('date_event_end')->nullable();
            $table->string('duration')->nullable();
            $table->text('itinerary')->nullable();
            $table->text('inclusion')->nullable();
            $table->text('exclusion')->nullable();
            $table->text('additional')->nullable();
            $table->integer('capacity')->nullable();
            $table->boolean('is_free')->default(false);
            $table->boolean('is_active')->default(false);
            $table->string('default_img')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index(['is_active', 'date_event']);
            $table->index('village_id');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
