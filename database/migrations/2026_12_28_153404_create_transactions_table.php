<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pickup_request_id')
                ->unique()
                ->constrained('pickup_requests')
                ->restrictOnDelete();

            $table->decimal('total_amount', 12, 2);

            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'digital_wallet'
            ])->nullable();

            $table->enum('payment_status', [
                'pending',
                'paid'
            ])->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};