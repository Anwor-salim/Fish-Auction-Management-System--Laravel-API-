<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('buyer_id'); // المشتري
            $table->unsignedBigInteger('fish_post_id'); // الإعلان

            $table->integer('quantity')->default(1);

            $table->enum('status', ['pending', 'accepted', 'rejected', 'completed'])
                  ->default('pending');

            $table->timestamps();

            $table->foreign('buyer_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('fish_post_id')
                ->references('id')->on('fish_posts')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
