<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('collector_status', [
                'pending',
                'approved',
                'rejected'
            ])->nullable();
        });

        DB::table('users')
            ->where('role', 'collector')
            ->update(['collector_status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('collector_status');
        });
    }
};