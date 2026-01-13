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
        Schema::create('committee_members', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('name'); // مثال: د. محمد أحمد العبيدي
        $table->string('position'); // مثال: أستاذ السيرة النبوية
        $table->string('role'); // رئيس اللجنة أو عضو
        $table->string('image')->nullable(); // مسار الصورة الشخصية
        $table->string('degree'); // مثال: دكتوراه في السيرة النبوية
        $table->text('bio')->nullable(); // مختصر الإنجازات
        $table->integer('sort_order')->default(0); // لترتيب ظهورهم في الصفحة
        $table->timestamps();
    });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('committee_members');
    }
};
