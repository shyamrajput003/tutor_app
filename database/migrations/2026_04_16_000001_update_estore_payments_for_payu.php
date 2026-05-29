<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estore_payments', function (Blueprint $table) {
            // Make Razorpay-only fields nullable so we can store PayU payments too.
            $table->string('razorpay_payment_id')->nullable()->change();
            $table->string('razorpay_order_id')->nullable()->change();
            $table->string('razorpay_signature')->nullable()->change();

            // Add gateway-agnostic fields for PayU (and future gateways).
            if (!Schema::hasColumn('estore_payments', 'payment_gateway')) {
                $table->string('payment_gateway')->default('razorpay')->after('product_id');
            }
            if (!Schema::hasColumn('estore_payments', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('payment_gateway'); // PayU txnid
            }
            if (!Schema::hasColumn('estore_payments', 'gateway_payment_id')) {
                $table->string('gateway_payment_id')->nullable()->after('transaction_id'); // PayU mihpayid / Razorpay payment_id
            }
            if (!Schema::hasColumn('estore_payments', 'payment_response')) {
                $table->longText('payment_response')->nullable()->after('gateway_payment_id');
            }

            // PayU flow starts pending.
            $table->string('status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('estore_payments', function (Blueprint $table) {
            // Revert status default (best-effort)
            $table->string('status')->default('success')->change();

            if (Schema::hasColumn('estore_payments', 'payment_gateway')) {
                $table->dropColumn('payment_gateway');
            }
            if (Schema::hasColumn('estore_payments', 'transaction_id')) {
                $table->dropColumn('transaction_id');
            }
            if (Schema::hasColumn('estore_payments', 'gateway_payment_id')) {
                $table->dropColumn('gateway_payment_id');
            }
            if (Schema::hasColumn('estore_payments', 'payment_response')) {
                $table->dropColumn('payment_response');
            }

            $table->string('razorpay_payment_id')->nullable(false)->change();
            $table->string('razorpay_order_id')->nullable(false)->change();
            $table->string('razorpay_signature')->nullable(false)->change();
        });
    }
};

