<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fish_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fish_post_id'); // الإعلان
            $table->string('image_path');
            $table->timestamps();

            $table->foreign('fish_post_id')->references('id')->on('fish_posts')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fish_images');
    }
};
