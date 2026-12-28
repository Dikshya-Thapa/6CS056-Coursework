<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('household_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('collector_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('pickup_address');
            $table->string('area')->index();

            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->date('pickup_date');
            $table->time('pickup_time')->nullable();

            $table->text('notes')->nullable();

            $table->enum('status', [
                'pending',
                'accepted',
                'collected',
                'completed',
                'cancelled'
            ])->default('pending')->index();

            $table->decimal('estimated_amount', 12, 2)
                ->default(0);

            $table->decimal('final_amount', 12, 2)
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_requests');
    }
};