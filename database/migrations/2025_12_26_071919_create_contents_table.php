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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();

        
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            $table->string('judul');
            $table->text('isi_materi')->nullable(); 
            $table->string('content_type'); 
            $table->integer('duration_minutes')->default(0)->nullable(); 
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
