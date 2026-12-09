<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update users table with phone_verified_at and phone_normalized
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone_verified_at')) {
                $table->timestamp('phone_verified_at')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'phone_normalized')) {
                $table->string('phone_normalized', 30)->nullable()->unique()->after('phone_verified_at');
            }
        });

        // 2. Backfill existing active accounts so they satisfy verification policies
        $now = now();
        DB::table('users')->where('email', 'admin@gmail.com')->update([
            'email_verified_at' => $now,
            'phone' => '+91 98765 43210',
            'phone_normalized' => '+919876543210',
            'phone_verified_at' => $now,
        ]);

        DB::table('users')->where('email', 'customer@gmail.com')->update([
            'email_verified_at' => $now,
            'phone' => '+91 99250 70310',
            'phone_normalized' => '+919925070310',
            'phone_verified_at' => $now,
        ]);

        DB::table('users')->where('email', 'vibhor123@gmail.com')->update([
            'email_verified_at' => $now,
            'phone' => '+91 92651 14760',
            'phone_normalized' => '+919265114760',
            'phone_verified_at' => $now,
        ]);

        DB::table('users')->where('email', 'abc@gmail.com')->update([
            'email_verified_at' => $now,
            'phone' => '+91 99999 00001',
            'phone_normalized' => '+919999900001',
            'phone_verified_at' => $now,
        ]);

        // 3. Create pending_registrations table
        if (! Schema::hasTable('pending_registrations')) {
            Schema::create('pending_registrations', function (Blueprint $table) {
                $table->id();
                $table->string('token', 64)->unique();
                $table->string('name');
                $table->string('email')->index();
                $table->string('phone')->nullable();
                $table->string('phone_normalized', 30)->nullable()->index();
                $table->string('password_hash');
                $table->unsignedInteger('age')->nullable();
                $table->date('date_of_birth')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->timestamp('phone_verified_at')->nullable();
                $table->dateTime('expires_at')->nullable()->index();
                $table->timestamps();
            });
        }

        // 4. Create otp_challenges table
        if (! Schema::hasTable('otp_challenges')) {
            Schema::create('otp_challenges', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
                $table->foreignId('pending_registration_id')->nullable()->constrained('pending_registrations')->cascadeOnDelete();
                $table->string('purpose', 50); // registration_email, registration_phone, login_email, login_phone, etc.
                $table->string('channel', 20); // email, sms
                $table->string('destination', 191);
                $table->string('code_hash', 64); // HMAC-SHA256 hex string
                $table->dateTime('expires_at')->nullable()->index();
                $table->unsignedInteger('attempt_count')->default(0);
                $table->unsignedInteger('max_attempts')->default(5);
                $table->unsignedInteger('resend_count')->default(0);
                $table->timestamp('last_sent_at')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->timestamp('consumed_at')->nullable();
                $table->timestamp('invalidated_at')->nullable();
                $table->timestamps();

                $table->index(['destination', 'purpose']);
                $table->index(['user_id', 'purpose']);
                $table->index(['pending_registration_id', 'purpose']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_challenges');
        Schema::dropIfExists('pending_registrations');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone_normalized')) {
                $table->dropColumn('phone_normalized');
            }
            if (Schema::hasColumn('users', 'phone_verified_at')) {
                $table->dropColumn('phone_verified_at');
            }
        });
    }
};
