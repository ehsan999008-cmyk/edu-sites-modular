<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('course_sessions')->onDelete('cascade');
            $table->string('file_path');
            $table->string('type'); // video/pdf — دسته‌بندی کلی برای منطق برنامه
            $table->string('extension', 20)->nullable();    // مثلا mp4, pdf
            $table->string('mime_type')->nullable();        // مثلا video/mp4, application/pdf
            $table->unsignedBigInteger('size')->nullable(); // حجم فایل به بایت
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
