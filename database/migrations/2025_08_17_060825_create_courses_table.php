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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->integer('duration_months')->nullable();
            $table->decimal('fees', 10, 2)->nullable();
            $table->string('level')->nullable(); // beginner, intermediate, advanced
            $table->json('subjects')->nullable();
            $table->foreignId('teacher_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('max_students')->nullable();
            $table->integer('enrolled_students')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'completed', 'cancelled'])->default('active');
            $table->json('schedule')->nullable(); // class timings
            $table->text('requirements')->nullable();
            $table->text('syllabus')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
