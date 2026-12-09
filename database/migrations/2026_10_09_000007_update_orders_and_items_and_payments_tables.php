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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0)->after('reference_id');
            $table->decimal('shipping_total', 10, 2)->default(0)->after('total_tax');
            $table->string('payment_status')->default('pending')->after('status');
            $table->string('recipient_name')->nullable()->after('payment_status');
            $table->string('phone')->nullable()->after('recipient_name');
            $table->string('address_line_1')->nullable()->after('phone');
            $table->string('address_line_2')->nullable()->after('address_line_1');
            $table->string('city')->nullable()->after('address_line_2');
            $table->string('state')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('state');
            $table->string('country')->default('India')->after('postal_code');
            $table->text('notes')->nullable()->after('country');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('order_id')->constrained('products')->onDelete('set null');
            $table->foreignId('variant_id')->nullable()->after('product_id')->constrained('product_variants')->onDelete('set null');
            $table->string('sku')->nullable()->after('product_name');
            $table->string('size')->nullable()->after('sku');
            $table->string('color')->nullable()->after('size');
            $table->string('image')->nullable()->after('color');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway')->default('razorpay')->after('reference_id');
            $table->string('razorpay_order_id')->nullable()->index()->after('gateway');
            $table->string('razorpay_payment_id')->nullable()->index()->after('razorpay_order_id');
            $table->text('razorpay_signature')->nullable()->after('razorpay_payment_id');
            $table->timestamp('verified_at')->nullable()->after('status');
            $table->string('error_code')->nullable()->after('verified_at');
            $table->text('error_description')->nullable()->after('error_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['razorpay_order_id']);
            $table->dropIndex(['razorpay_payment_id']);
            $table->dropColumn([
                'gateway',
                'razorpay_order_id',
                'razorpay_payment_id',
                'razorpay_signature',
                'verified_at',
                'error_code',
                'error_description'
            ]);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['variant_id']);
            $table->dropColumn(['product_id', 'variant_id', 'sku', 'size', 'color', 'image']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal',
                'shipping_total',
                'payment_status',
                'recipient_name',
                'phone',
                'address_line_1',
                'address_line_2',
                'city',
                'state',
                'postal_code',
                'country',
                'notes'
            ]);
        });
    }
};
