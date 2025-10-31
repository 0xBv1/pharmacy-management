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
        Schema::create('pharmaceuticals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmaceutical_category_id')->constrained('pharmaceutical_categories')->onDelete('cascade');
            $table->decimal('price', 10, 2);
            $table->boolean('status')->default(true);
            $table->string('image')->nullable();
            $table->text('name'); // {"ar": "", "en": ""}
            $table->text('description')->nullable(); // {"ar": "", "en": ""}
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmaceuticals');
    }
};
