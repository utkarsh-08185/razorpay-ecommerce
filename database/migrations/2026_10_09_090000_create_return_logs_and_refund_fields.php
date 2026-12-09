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
        // 1. Create return_logs table
        Schema::create('return_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('return_number')->unique();
            $table->string('reason')->nullable();
            $table->decimal('refund_amount', 10, 2)->default(0.00);
            $table->string('currency', 10)->default('INR');
            $table->string('status', 30)->default('initiated'); // initiated, processed, failed, completed
            $table->string('razorpay_payment_id')->nullable()->index();
            $table->string('razorpay_refund_id')->nullable()->index();
            $table->string('gateway_status')->nullable();
            $table->json('gateway_response')->nullable();
            $table->boolean('restocked')->default(true);
            $table->string('cancelled_by', 30)->default('customer'); // customer, admin, system
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Add refund columns to payments table and widen status column
        Schema::table('payments', function (Blueprint $table) {
            $table->string('status', 30)->default('pending')->change();
            $table->string('razorpay_refund_id')->nullable()->index()->after('razorpay_signature');
            $table->decimal('refund_amount', 10, 2)->nullable()->after('razorpay_refund_id');
            $table->timestamp('refunded_at')->nullable()->after('refund_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_logs');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['razorpay_refund_id']);
            $table->dropColumn(['razorpay_refund_id', 'refund_amount', 'refunded_at']);
        });
    }
};
