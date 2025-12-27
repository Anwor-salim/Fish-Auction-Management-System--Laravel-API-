<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('phone')->nullable();         // رقم رئيسي
            $table->string('alternate_phone')->nullable()->after('phone');      // رقم بديل
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['phone', 'alternate_phone']);  // إزالة الأعمدة إذا رجعنا خطوة للوراء
        });
    }
};
