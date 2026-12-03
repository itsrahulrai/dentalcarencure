<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_speaks', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('video_path');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed existing 4 homepage videos so live site remains identical
        $now = now();
        DB::table('patient_speaks')->insert([
            ['title' => 'Patient Testimonial 1', 'video_path' => 'images/v1.mp4', 'sort_order' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Patient Testimonial 2', 'video_path' => 'images/v2.mp4', 'sort_order' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Patient Testimonial 3', 'video_path' => 'images/v3a.mp4', 'sort_order' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Patient Testimonial 4', 'video_path' => 'images/v4a.mp4', 'sort_order' => 4, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_speaks');
    }
};
