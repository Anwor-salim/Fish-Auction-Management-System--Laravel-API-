<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fish_posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // الصياد صاحب الإعلان
            $table->string('name')->nullable();                // اسم السمك
            $table->string('type');                // نوع السمك
            $table->decimal('weight', 8, 2)->nullable(); // وزن السمك بالكيلوغرام
            $table->string('title');               // عنوان الإعلان
            $table->text('description')->nullable(); // وصف الإعلان
            $table->decimal('price', 8, 2);        // السعر
            $table->integer('quantity')->default(1); // الكمية المتاحة
            $table->enum('status', ['available', 'sold'])->default('available'); // حالة الإعلان
            $table->timestamps();

            // العلاقة مع جدول المستخدمين
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fish_posts');
    }
};
