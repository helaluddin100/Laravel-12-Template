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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('mobile')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->string('password')->nullable();

            // Role Based Authentication
            $table->enum('role', ['admin', 'user', 'vendor', 'delivery'])->default('user');

            // OAuth - Google Login
            $table->string('google_id')->nullable()->unique();
            $table->string('google_email')->nullable();
            $table->string('google_avatar')->nullable();

            // OAuth - Facebook Login
            $table->string('facebook_id')->nullable()->unique();
            $table->string('facebook_email')->nullable();
            $table->string('facebook_avatar')->nullable();

            // Mobile App Fields
            $table->string('device_id')->nullable();
            $table->text('fcm_token')->nullable();
            $table->string('device_type')->nullable()->comment('android, ios, web');
            $table->string('app_version')->nullable();

            // Bangladesh Specific Fields
            $table->string('nid')->nullable()->unique()->comment('National ID Card');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();

            // Address Fields (Bangladesh)
            $table->text('address')->nullable();
            $table->string('division')->nullable()->comment('ঢাকা, চট্টগ্রাম, etc');
            $table->string('district')->nullable()->comment('Dhaka, Chittagong, etc');
            $table->string('upazila')->nullable()->comment('Thana/Upazila');
            $table->string('union')->nullable();
            $table->string('post_code')->nullable();

            // Profile Information
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();

            // Additional Mobile App Fields
            $table->string('referral_code')->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
