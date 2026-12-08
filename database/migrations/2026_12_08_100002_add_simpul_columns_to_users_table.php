<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('foundation_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('phone')->nullable()->index()->after('email');
            $table->string('avatar')->nullable()->after('password');
            $table->string('kiosk_pin_hash')->nullable()->after('avatar');
            $table->boolean('is_active')->default(true)->after('kiosk_pin_hash');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->softDeletes();
        });

        Schema::create('user_role_scopes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('school_unit_id')->nullable()->constrained()->cascadeOnDelete();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'role_id', 'school_unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_role_scopes');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('foundation_id');
            $table->dropColumn([
                'phone',
                'avatar',
                'kiosk_pin_hash',
                'is_active',
                'last_login_at',
                'deleted_at',
            ]);
        });
    }
};
