<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->onDelete('cascade');
            $table->foreignId('content_id')->constrained('contents')->onDelete('cascade');
            $table->boolean('is_done')->default(false);
            $table->timestamps();
            $table->unique(['enrollment_id', 'content_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('content_progress');
    }
};
