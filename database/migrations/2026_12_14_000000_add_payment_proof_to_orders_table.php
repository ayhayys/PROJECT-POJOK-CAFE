<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_status', ['unpaid', 'awaiting_verification', 'paid'])
                ->default('unpaid')
                ->change();
            $table->string('payment_proof')->nullable()->after('payment_method');
            $table->timestamp('payment_proof_uploaded_at')->nullable()->after('payment_proof');
            $table->string('payment_rejection_note')->nullable()->after('payment_proof_uploaded_at');
            $table->timestamp('payment_due_at')->nullable()->after('payment_rejection_note');
        });
    }

    public function down(): void
    {
        DB::table('orders')->where('payment_status', 'awaiting_verification')->update(['payment_status' => 'unpaid']);

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'payment_proof_uploaded_at', 'payment_rejection_note', 'payment_due_at']);
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid')->change();
        });
    }
};
