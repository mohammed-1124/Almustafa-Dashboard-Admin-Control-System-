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
        Schema::create('books', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('title'); // عنوان الكتاب
        $table->string('author')->default('د. علي الشبيلي'); // المؤلف
        $table->enum('category', ['children', 'youth']); // الفئة: أطفال أو شباب
        $table->text('description'); // وصف الكتاب
        $table->string('cover_image')->nullable(); // مسار صورة الغلاف
        $table->string('purchase_link')->nullable(); // رابط الشراء إن وجد
        $table->boolean('is_active')->default(true); // حالة العرض
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
