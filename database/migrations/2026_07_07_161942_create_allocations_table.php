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
        Schema::create('allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('depots_id')->constrained('depots');
            $table->foreignId('vehicals_id')->constrained('vehicals');
            $table->foreignId('drivers_id')->constrained('drivers');
            $table->foreignId('helpers_id')->constrained('helpers');
            $table->foreignId('routes_id')->constrained('routes');
            $table->foreignId('users_id')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allocations');
    }
};
