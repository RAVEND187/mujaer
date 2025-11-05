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
        Schema::create('pdf_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('offering_id');
            $table->foreign('offering_id')->references('id')->on('course_offerings')->onDelete('cascade');
            $table->string('title')->nullable();
            $table->string('file_url');
            $table->uuid('uploaded_by')->nullable();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdf_materials');
    }
};
