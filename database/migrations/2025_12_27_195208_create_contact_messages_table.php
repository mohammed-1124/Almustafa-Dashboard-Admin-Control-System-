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
       Schema::create('contact_messages', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('name');    // اسم المرسل
        $table->string('email');   // بريده
        $table->string('subject'); // موضوع الرسالة
        $table->text('message');   // نص الرسالة
        $table->boolean('is_read')->default(false); // هل قرأها المدير؟
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
