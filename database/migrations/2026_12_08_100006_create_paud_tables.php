<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_authorizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('relationship');
            $table->string('phone');
            $table->string('photo_path');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pickup_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pickup_authorization_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('picked_up_at');
            $table->foreignId('verified_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('verification_method', ['qr_scan', 'photo_match']);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('employees')->cascadeOnDelete();
            $table->date('report_date');
            $table->json('activities');
            $table->json('photos')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('student_health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->text('allergies')->nullable();
            $table->json('immunizations')->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->date('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_health_records');
        Schema::dropIfExists('daily_reports');
        Schema::dropIfExists('pickup_logs');
        Schema::dropIfExists('pickup_authorizations');
    }
};
