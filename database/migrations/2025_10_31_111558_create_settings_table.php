<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, textarea, image, boolean
            $table->text('description')->nullable();
            $table->timestamps();
        });
        
        // Insert default settings
        DB::table('settings')->insert([
            ['key' => 'site_name', 'value' => 'Pharmacy Management', 'type' => 'text', 'description' => 'Site Name', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_logo', 'value' => null, 'type' => 'image', 'description' => 'Site Logo', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_address', 'value' => null, 'type' => 'textarea', 'description' => 'Site Address', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_email', 'value' => null, 'type' => 'text', 'description' => 'Site Email', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_phone', 'value' => null, 'type' => 'text', 'description' => 'Site Phone', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_description', 'value' => null, 'type' => 'textarea', 'description' => 'Site Description', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
