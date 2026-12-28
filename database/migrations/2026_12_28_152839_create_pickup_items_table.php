<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pickup_request_id')
                ->constrained('pickup_requests')
                ->cascadeOnDelete();

            $table->foreignId('scrap_category_id')
                ->constrained('scrap_categories')
                ->restrictOnDelete();

            $table->decimal('estimated_weight', 8, 2);
            $table->decimal('actual_weight', 8, 2)
                ->nullable();

            $table->decimal('price_per_kg', 10, 2);

            $table->string('photo')->nullable();

            $table->decimal('estimated_amount', 12, 2);
            $table->decimal('final_amount', 12, 2)
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_items');
    }
};