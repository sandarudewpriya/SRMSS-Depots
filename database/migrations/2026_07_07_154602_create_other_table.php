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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('Name');
            $table->string('Mobile_Number')->unique();
            $table->string('Licence_Number')->unique();
            $table->date('Licence_ExDate');
        });

        Schema::create('depots',function (Blueprint $table){
            $table->id();
            $table->string('Name')->unique();
            $table->string('Town');
        });

        Schema::create('helpers', function (Blueprint $table) {
            $table->id();
            $table->string('Name');
            $table->string('Mobile_Number')->unique();
            $table->string('Licence_Number')->unique();
            $table->date('Licence_ExDate');
        });

        Schema::create('routes',function (Blueprint $table){
            $table->id();
            $table->string('Route_Number')->unique();
            $table->string('Name');
            $table->string('Start_Town');
            $table->string('End_Town');
            $table->string('Description');
            $table->decimal('Total_Distance');
            $table->string('Map_Link');
        });

        Schema::create('vehicals',function (Blueprint $table){
            $table->id();
            $table->string('Bus_Number')->unique();
            $table->integer('Seating_Capacity');
            $table->date('Service_Date');
            $table->integer('Service_Mileage');
            $table->string('Licence_Update');
            $table->integer('KM_Per_Litter');
            $table->string('Engin_Capacity');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('depots');
        Schema::dropIfExists('helpers');
        Schema::dropIfExists('vehicals');
        Schema::dropIfExists('routes');
    }
};
