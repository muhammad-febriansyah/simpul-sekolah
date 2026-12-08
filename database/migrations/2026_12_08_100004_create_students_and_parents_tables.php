<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('foundation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('current_unit_id')->constrained('school_units')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nis_yayasan')->unique();
            $table->string('nisn')->nullable()->index();
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->string('birth_place');
            $table->date('birth_date');
            $table->string('photo')->nullable();
            $table->boolean('photo_publish_consent')->default(false);
            $table->enum('status', ['active', 'graduated', 'transferred', 'withdrawn'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('parents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nik')->nullable();
            $table->string('occupation')->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->timestamps();
        });

        Schema::create('student_parent', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->constrained('parents')->cascadeOnDelete();
            $table->enum('relationship', ['ayah', 'ibu', 'wali']);
            $table->boolean('is_primary_billing')->default(true);
            $table->timestamps();

            $table->unique(['student_id', 'parent_id']);
        });

        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('roll_number')->nullable();
            $table->enum('status', ['active', 'promoted', 'retained', 'graduated', 'transferred'])->default('active');
            $table->date('enrolled_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('student_parent');
        Schema::dropIfExists('parents');
        Schema::dropIfExists('students');
    }
};
