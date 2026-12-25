<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('course_name', 150);
            $table->string('course_code', 30)->nullable();
            $table->string('author_name', 120);
            $table->string('material_type', 40)->index();
            $table->string('academic_year', 20);
            $table->string('semester', 20)->index();
            $table->text('description');
            $table->string('file_path', 255);
            $table->string('file_name', 255);
            $table->string('file_mime', 100);
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedBigInteger('download_count')->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index('study_program_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_materials');
    }
};
