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
        Schema::create('pharmaceutical_categories', function (Blueprint $table) {
            $table->id();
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
        Schema::dropIfExists('pharmaceutical_categories');
    }
};
